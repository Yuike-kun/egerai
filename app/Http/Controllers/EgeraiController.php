<?php

namespace App\Http\Controllers;

use App\Services\ProposalDocumentGenerator;
use App\Services\KkprlAssistant;
use App\Services\DocumentImageExtractor;
use Illuminate\Support\Facades\File;
use Illuminate\Support\Str;
use Illuminate\Http\Request;
use Inertia\Inertia;
use Inertia\Response;

class EgeraiController extends Controller
{
    private function proposal(): array
    {
        return [
            'applicantName' => 'PT Samudra Bahari Makassar', 'company' => 'PT Samudra Bahari Makassar',
            'area' => '125,50 Ha', 'location' => 'Kecamatan Mariso, Kota Makassar, Sulawesi Selatan',
            'activity' => 'Pembangunan fasilitas pendukung wisata bahari',
            'coordinates' => [['no' => 1, 'latitude' => '-5.152540', 'longitude' => '119.404780'], ['no' => 2, 'latitude' => '-5.153020', 'longitude' => '119.405210'], ['no' => 3, 'latitude' => '-5.153480', 'longitude' => '119.404510']],
        ];
    }

    public function home(): Response { return Inertia::render('Home'); }
    public function login(): Response { return Inertia::render('Login'); }
    public function assistant(): Response { return Inertia::render('Assistant'); }
    public function manual(): Response { return Inertia::render('ManualProposal', ['proposal' => $this->proposal()]); }
    public function review(Request $request): Response
    {
        if ($request->isMethod('post')) {
            $request->validate(['proposal' => 'required|file|mimes:pdf,docx|max:30720', 'report' => 'required|file|mimes:pdf,docx|max:30720']);
            $jobId = Str::uuid()->toString(); $base = storage_path('app/private/egerai/'.$jobId); File::ensureDirectoryExists($base);
            $images = [];
            foreach (['proposal', 'report'] as $source) {
                $file = $request->file($source); $path = $base.'/'.$source.'.'.$file->getClientOriginalExtension(); $file->move($base, basename($path));
                foreach ((new DocumentImageExtractor())->extract($path, $source, $base.'/images-'.$source) as $tag => $paths) $images[$tag] = array_merge($images[$tag] ?? [], $paths);
            }
            $request->session()->put('egerai_jobs.'.$jobId, ['images' => $images]);
            return Inertia::render('Review', ['proposal' => $this->proposal(), 'jobId' => $jobId, 'imageCount' => collect($images)->flatten()->count()]);
        }
        return Inertia::render('Review', ['proposal' => $this->proposal(), 'jobId' => null, 'imageCount' => 0]);
    }
    public function history(): Response { return Inertia::render('History', ['items' => [['date' => '14 Agustus 2026, 09.42 WITA', 'applicant' => 'PT Samudra Bahari Makassar', 'source' => 'Generate Dokumen Final'], ['date' => '13 Agustus 2026, 14.10 WITA', 'applicant' => 'CV Pesisir Indah', 'source' => 'Unduh Draft']]]); }
    public function drafts(): Response { return Inertia::render('Drafts', ['items' => [['id' => 'DRF-2026-001', 'date' => '14 Agustus 2026', 'applicant' => 'PT Samudra Bahari Makassar', 'progress' => 72], ['id' => 'DRF-2026-002', 'date' => '12 Agustus 2026', 'applicant' => 'CV Pesisir Indah', 'progress' => 45]]]); }

    public function loginSubmit(Request $request): \Illuminate\Http\RedirectResponse { $request->validate(['kode_nama' => 'required', 'kode_petugas' => 'required']); $request->session()->put('egerai_user', $request->kode_nama); return to_route('home'); }
    public function logout(Request $request): \Illuminate\Http\RedirectResponse { $request->session()->forget('egerai_user'); return to_route('home'); }
    public function saveDraft(): \Illuminate\Http\RedirectResponse { return to_route('proposal.manual')->with('success', 'Draft berhasil disimpan.'); }
    public function downloadDraft(Request $request): \Symfony\Component\HttpFoundation\Response { return $this->downloadWord($request, 'Draft_Proposal_PKKPRL'); }
    public function finalize(Request $request): \Symfony\Component\HttpFoundation\Response { return $this->downloadWord($request, 'Proposal_Teknis_PKKPRL'); }
    public function chat(Request $request, KkprlAssistant $assistant): array
    {
        $request->validate(['messages' => 'required|array|min:1|max:20', 'messages.*.role' => 'required|in:user,assistant', 'messages.*.content' => 'required|string|max:4000']);
        return ['reply' => $assistant->reply($request->input('messages'))];
    }

    private function downloadWord(Request $request, string $prefix): \Symfony\Component\HttpFoundation\Response
    {
        $proposal = $this->proposal();
        $data = array_merge($proposal, $request->only(['applicantName', 'company', 'activity', 'area', 'location', 'position', 'nib', 'npwp', 'phone', 'email', 'waterName', 'kbli', 'date', 'schedule']));
        $company = $data['company'] ?: $proposal['company'];
        $safeCompany = preg_replace('/[^A-Za-z0-9_-]+/', '_', $company) ?: 'PKKPRL';
        $path = storage_path('app/private/'.$prefix.'_'.uniqid().'.docx');
        $images = $request->session()->get('egerai_jobs.'.$request->string('jobId')->toString().'.images', []);
        (new ProposalDocumentGenerator())->create($data, $path, $images);

        return response()->download($path, $prefix.'_'.$safeCompany.'.docx', [
            'Content-Type' => 'application/vnd.openxmlformats-officedocument.wordprocessingml.document',
        ])->deleteFileAfterSend(true);
    }
}
