<?php

namespace App\Http\Controllers\Admin;

use App\Enums\RegistrationStatus;
use App\Http\Controllers\Controller;
use App\Models\Registration;
use Illuminate\Contracts\View\View;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;
use Symfony\Component\HttpFoundation\StreamedResponse;

class RegistrationController extends Controller
{
    public function index(): View
    {
        $registrations = Registration::query()
            ->with('program')
            ->orderByDesc('created_at')
            ->orderByDesc('id')
            ->get();

        return view('admin.registrations.index', [
            'registrations' => $registrations,
            'statuses' => RegistrationStatus::cases(),
        ]);
    }

    public function updateStatus(Request $request, Registration $registration): RedirectResponse
    {
        $validated = $request->validate([
            'status' => ['required', Rule::in(RegistrationStatus::values())],
        ]);

        $registration->update([
            'status' => RegistrationStatus::from($validated['status']),
        ]);

        return redirect()
            ->route('admin.registrations.index')
            ->with('status', 'Status pendaftaran berhasil diperbarui.');
    }

    public function exportCsv(): StreamedResponse
    {
        $registrations = Registration::query()->orderBy('id')->get();

        return response()->streamDownload(function () use ($registrations): void {
            $handle = fopen('php://output', 'w');

            fputcsv($handle, [
                'ID',
                'Nama Anak',
                'Orang Tua',
                'Kelas',
                'Persetujuan Data',
                'Persetujuan Foto',
                'Status',
            ]);

            foreach ($registrations as $registration) {
                fputcsv($handle, [
                    $registration->id,
                    $registration->child_name,
                    $registration->parent_name,
                    $registration->age_group,
                    $registration->data_consent ? 'Ya' : 'Tidak',
                    $registration->photo_consent ? 'Ya' : 'Tidak',
                    $registration->status->value,
                ]);
            }

            fclose($handle);
        }, 'data-pendaftar-english-club.csv', [
            'Content-Type' => 'text/csv; charset=UTF-8',
        ]);
    }

    public function exportExcel(): StreamedResponse
    {
        $registrations = Registration::query()->orderBy('id')->get();

        return response()->streamDownload(function () use ($registrations): void {
            echo "\xEF\xBB\xBF";
            echo "ID\tNama Anak\tOrang Tua\tKelas\tPersetujuan Data\tPersetujuan Foto\tStatus\n";

            foreach ($registrations as $registration) {
                $status = $registration->status->value;
                $dataConsent = $registration->data_consent ? 'Ya' : 'Tidak';
                $photoConsent = $registration->photo_consent ? 'Ya' : 'Tidak';

                echo implode("\t", [
                    $registration->id,
                    str_replace(["\t", "\n", "\r"], ' ', $registration->child_name),
                    str_replace(["\t", "\n", "\r"], ' ', $registration->parent_name),
                    str_replace(["\t", "\n", "\r"], ' ', $registration->age_group),
                    $dataConsent,
                    $photoConsent,
                    $status,
                ])."\n";
            }
        }, 'data-pendaftar-english-club.xls', [
            'Content-Type' => 'application/vnd.ms-excel; charset=UTF-8',
        ]);
    }
}
