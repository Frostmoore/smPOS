<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\FiscalReceipt;
use App\Models\Sale;
use App\Models\Store;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class FiscalController extends Controller
{
    public function index(Request $request, Store $store): JsonResponse
    {
        $receipts = FiscalReceipt::where('store_id', $store->id)
            ->with('sale')
            ->when($request->status, fn ($q, $s) => $q->where('status', $s))
            ->orderByDesc('created_at')
            ->paginate($request->per_page ?? 30);

        return response()->json($receipts);
    }

    public function show(Sale $sale): JsonResponse
    {
        $receipt = $sale->fiscalReceipt;

        if (!$receipt) {
            return response()->json(['message' => 'Scontrino fiscale non generato.'], 404);
        }

        return response()->json($receipt);
    }

    public function send(Request $request, Sale $sale): JsonResponse
    {
        if ($sale->status !== 'completed') {
            return response()->json(['message' => 'Solo le vendite completate possono essere trasmesse all\'SDI.'], 422);
        }

        $existing = $sale->fiscalReceipt;
        if ($existing && in_array($existing->status, ['accepted', 'sent'])) {
            return response()->json(['message' => 'Scontrino già inviato.'], 422);
        }

        // Genera numero ricevuta
        $year    = now()->format('Y');
        $count   = FiscalReceipt::where('store_id', $sale->store_id)->whereYear('created_at', $year)->count();
        $receiptNumber = sprintf('%s/%s/%05d', $sale->store_id, $year, $count + 1);

        // Genera XML mock (struttura FatturaPA semplificata)
        $xml = $this->generateMockXml($sale, $receiptNumber);

        $receipt = FiscalReceipt::updateOrCreate(
            ['sale_id' => $sale->id],
            [
                'store_id'       => $sale->store_id,
                'receipt_number' => $receiptNumber,
                'xml_payload'    => $xml,
                'status'         => 'pending',
            ]
        );

        // Mock: simula invio a SDI con risposta positiva
        $mockResponse = $this->mockSdiSubmit($xml);

        $receipt->update([
            'sent_at'        => now(),
            'response_code'  => $mockResponse['code'],
            'sdi_message_id' => $mockResponse['message_id'],
            'status'         => $mockResponse['success'] ? 'accepted' : 'error',
            'error_message'  => $mockResponse['success'] ? null : $mockResponse['error'],
        ]);

        $sale->update([
            'fiscal_receipt_number' => $receiptNumber,
            'sdi_status'            => $receipt->status,
        ]);

        return response()->json($receipt);
    }

    private function generateMockXml(Sale $sale, string $receiptNumber): string
    {
        $store    = $sale->store;
        $vatLines = '';

        foreach (($sale->vat_breakdown ?? []) as $rate => $data) {
            $vatLines .= "<AliquotaIVA>
                <Aliquota>{$rate}</Aliquota>
                <ImponibileImporto>{$data['taxable']}</ImponibileImporto>
                <Imposta>{$data['vat']}</Imposta>
            </AliquotaIVA>";
        }

        $items = '';
        foreach ($sale->items as $i => $item) {
            $items .= "<DettaglioLinee>
                <NumeroLinea>" . ($i + 1) . "</NumeroLinea>
                <Descrizione>{$item->product_name}</Descrizione>
                <Quantita>{$item->quantity}</Quantita>
                <PrezzoUnitario>{$item->unit_price}</PrezzoUnitario>
                <AliquotaIVA>{$item->vat_rate}</AliquotaIVA>
                <PrezzoTotale>{$item->line_taxable}</PrezzoTotale>
            </DettaglioLinee>";
        }

        return <<<XML
<?xml version="1.0" encoding="UTF-8"?>
<FatturaElettronica versione="FPR12" xmlns="http://ivaservizi.agenziaentrate.gov.it/docs/xsd/fatture/v1.2">
    <FatturaElettronicaHeader>
        <DatiTrasmissione>
            <IdTrasmittente>
                <IdPaese>IT</IdPaese>
                <IdCodice>{$store->vat_number}</IdCodice>
            </IdTrasmittente>
            <ProgressivoInvio>{$receiptNumber}</ProgressivoInvio>
            <FormatoTrasmissione>FPR12</FormatoTrasmissione>
            <CodiceDestinatario>{$store->sdi_recipient_code}</CodiceDestinatario>
        </DatiTrasmissione>
        <CedentePrestatore>
            <DatiAnagrafici>
                <IdFiscaleIVA>
                    <IdPaese>IT</IdPaese>
                    <IdCodice>{$store->vat_number}</IdCodice>
                </IdFiscaleIVA>
                <Anagrafica><Denominazione>{$store->name}</Denominazione></Anagrafica>
                <RegimeFiscale>RF01</RegimeFiscale>
            </DatiAnagrafici>
            <Sede>
                <Indirizzo>{$store->address}</Indirizzo>
                <CAP>{$store->zip_code}</CAP>
                <Comune>{$store->city}</Comune>
                <Nazione>IT</Nazione>
            </Sede>
        </CedentePrestatore>
    </FatturaElettronicaHeader>
    <FatturaElettronicaBody>
        <DatiGenerali>
            <DatiGeneraliDocumento>
                <TipoDocumento>TD01</TipoDocumento>
                <Divisa>EUR</Divisa>
                <Data>{$sale->created_at->format('Y-m-d')}</Data>
                <Numero>{$receiptNumber}</Numero>
                <ImportoTotaleDocumento>{$sale->total}</ImportoTotaleDocumento>
            </DatiGeneraliDocumento>
        </DatiGenerali>
        <DatiBeniServizi>
            {$items}
            <DatiRiepilogo>
                {$vatLines}
            </DatiRiepilogo>
        </DatiBeniServizi>
    </FatturaElettronicaBody>
</FatturaElettronica>
XML;
    }

    private function mockSdiSubmit(string $xml): array
    {
        // Mock: 95% successo, 5% errore simulato
        if (rand(1, 100) <= 95) {
            return [
                'success'    => true,
                'code'       => 'RC001',
                'message_id' => 'SDI-' . strtoupper(substr(md5(uniqid()), 0, 12)),
                'error'      => null,
            ];
        }

        return [
            'success'    => false,
            'code'       => 'ERR001',
            'message_id' => null,
            'error'      => 'Errore di validazione XML (mock)',
        ];
    }
}
