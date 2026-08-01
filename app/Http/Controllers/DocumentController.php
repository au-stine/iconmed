<?php

namespace App\Http\Controllers;

use App\Models\Order;
use App\Models\Product;
use Barryvdh\DomPDF\Facade\Pdf;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Gate;

class DocumentController extends Controller
{
    /**
     * Tax invoice — what the customer owes.
     */
    public function invoice(Order $order)
    {
        return $this->orderDocument($order, 'invoice', 'Invoice', 'INV');
    }

    /**
     * Cash sale receipt — proof of payment received.
     */
    public function cashSale(Order $order)
    {
        return $this->orderDocument($order, 'cash-sale', 'Cash Sale', 'CS');
    }

    /**
     * Delivery note — what physically ships. Deliberately omits prices.
     */
    public function deliveryNote(Order $order)
    {
        return $this->orderDocument($order, 'delivery-note', 'Delivery Note', 'DN');
    }

    /**
     * Inventory sheet for a set of catalog products chosen by the user.
     *
     * POST rather than GET: the selection can be long enough to run past a
     * sane query-string limit, and this is not a bookmarkable resource.
     */
    public function inventory(Request $request)
    {
        $validated = $request->validate([
            'products'   => ['required', 'array', 'min:1', 'max:500'],
            'products.*' => ['integer', 'exists:products,id'],
        ], [
            'products.required' => 'Select at least one product to export.',
        ]);

        $user = $request->user();

        $products = Product::whereIn('id', $validated['products'])
            ->orderBy('category')
            ->orderBy('name')
            ->get();

        $data = [
            'title'       => 'Inventory Sheet',
            'products'    => $products,
            'user'        => $user,
            'priceColumn' => $user->priceColumn(),
            // Admins get every tier; everyone else sees only the price they pay.
            'showAllTiers' => $user->isAdmin(),
            'generatedAt' => now(),
            'reference'   => 'INV-LIST-'.now()->format('Ymd-His'),
        ];

        return $this->render('pdf.inventory', $data, "inventory-{$data['reference']}.pdf");
    }

    /**
     * Shared path for the three order-scoped documents.
     */
    private function orderDocument(Order $order, string $view, string $title, string $prefix)
    {
        Gate::authorize('downloadDocuments', $order);

        $order->load(['user', 'items.product']);

        $reference = $prefix.'-'.str_replace('ICM-', '', $order->order_number);

        return $this->render("pdf.{$view}", [
            'order'       => $order,
            'title'       => $title,
            'reference'   => $reference,
            'generatedAt' => now(),
        ], strtolower($reference).'.pdf');
    }

    /**
     * Render a Blade view to a downloadable PDF.
     *
     * DejaVu Sans is dompdf's bundled unicode font — without it the KES
     * amounts and any non-ASCII customer names render as boxes.
     */
    private function render(string $view, array $data, string $filename)
    {
        $pdf = Pdf::loadView($view, $data)
            ->setPaper('a4')
            ->setOption('defaultFont', 'DejaVu Sans')
            ->setOption('isRemoteEnabled', false);

        return $pdf->download($filename);
    }
}
