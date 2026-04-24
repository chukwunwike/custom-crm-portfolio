<?php

namespace App\Http\Controllers;

use App\Models\Contact;
use App\Models\Company;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\StreamedResponse;

class ContactController extends Controller
{
    public function index(Request $request)
    {
        if ($request->has('export')) {
            return $this->exportCsv();
        }

        $contacts = Contact::with('company')->latest()->paginate(10);
        return view('contacts.index', compact('contacts'));
    }

    public function exportCsv()
    {
        $contacts = Contact::with('company')->get();

        $response = new StreamedResponse(function () use ($contacts) {
            $handle = fopen('php://output', 'w');
            fputcsv($handle, ['ID', 'First Name', 'Last Name', 'Email', 'Phone', 'Company', 'Status', 'Created At']);

            foreach ($contacts as $contact) {
                fputcsv($handle, [
                    $contact->id,
                    $contact->first_name,
                    $contact->last_name,
                    $contact->email,
                    $contact->phone,
                    $contact->company->name ?? 'N/A',
                    $contact->status,
                    $contact->created_at->format('Y-m-d')
                ]);
            }
            fclose($handle);
        });

        $response->headers->set('Content-Type', 'text/csv');
        $response->headers->set('Content-Disposition', 'attachment; filename="contacts_export.csv"');

        return $response;
    }
}
