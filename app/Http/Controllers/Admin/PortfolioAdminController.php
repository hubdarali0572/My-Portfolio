<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\PortfolioCertification;
use App\Models\PortfolioEducation;
use App\Models\PortfolioExperience;
use App\Models\PortfolioMessage;
use App\Models\PortfolioProfile;
use App\Models\PortfolioProject;
use App\Models\PortfolioService;
use App\Models\PortfolioSkill;
use App\Models\PortfolioTestimonial;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Schema;
use Inertia\Inertia;
use Inertia\Response;

class PortfolioAdminController extends Controller
{
    public function index(): Response
    {
        $profile = Schema::hasTable('portfolio_profiles') ? PortfolioProfile::first() : null;
        $skills = Schema::hasTable('portfolio_skills') ? PortfolioSkill::orderBy('order')->get() : [];
        $projects = Schema::hasTable('portfolio_projects') ? PortfolioProject::orderBy('order')->get() : [];
        $experiences = Schema::hasTable('portfolio_experiences') ? PortfolioExperience::orderBy('order')->get() : [];
        $services = Schema::hasTable('portfolio_services') ? PortfolioService::orderBy('order')->get() : [];
        $educations = Schema::hasTable('portfolio_educations') ? PortfolioEducation::orderBy('order')->get() : [];
        $certifications = Schema::hasTable('portfolio_certifications') ? PortfolioCertification::orderBy('order')->get() : [];
        $testimonials = Schema::hasTable('portfolio_testimonials') ? PortfolioTestimonial::orderBy('order')->get() : [];
        $messages = Schema::hasTable('portfolio_messages') ? PortfolioMessage::latest()->get() : [];

        return Inertia::render('Admin/Portfolio/Index', [
            'profile' => $profile,
            'skills' => $skills,
            'projects' => $projects,
            'experiences' => $experiences,
            'services' => $services,
            'educations' => $educations,
            'certifications' => $certifications,
            'testimonials' => $testimonials,
            'messages' => $messages,
        ]);
    }

    // Profile update
    public function updateProfile(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'name' => ['required', 'string', 'max:120'],
            'role' => ['required', 'string', 'max:150'],
            'short_role' => ['nullable', 'string', 'max:150'],
            'availability' => ['required', 'string', 'max:150'],
            'experience_years' => ['required', 'string', 'max:20'],
            'projects_count' => ['required', 'string', 'max:20'],
            'clients_count' => ['required', 'string', 'max:20'],
            'satisfaction_rate' => ['required', 'string', 'max:20'],
            'location' => ['required', 'string', 'max:150'],
            'timezone' => ['nullable', 'string', 'max:150'],
            'email' => ['required', 'email', 'max:150'],
            'phone' => ['required', 'string', 'max:50'],
            'whatsapp' => ['nullable', 'string', 'max:50'],
            'cv_url' => ['nullable', 'string', 'max:255'],
            'github_url' => ['nullable', 'string', 'max:255'],
            'linkedin_url' => ['nullable', 'string', 'max:255'],
            'twitter_url' => ['nullable', 'string', 'max:255'],
            'bio_short' => ['nullable', 'string', 'max:1000'],
            'about_narrative' => ['nullable', 'string', 'max:5000'],
        ]);

        $profile = PortfolioProfile::first();
        if ($profile) {
            $profile->update($validated);
        } else {
            PortfolioProfile::create($validated);
        }

        return back()->with('success', 'Portfolio profile updated successfully.');
    }

    // Skills CRUD
    public function storeSkill(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'name' => ['required', 'string', 'max:100'],
            'category' => ['required', 'string', 'max:50'],
            'level' => ['required', 'integer', 'min:1', 'max:100'],
            'icon' => ['nullable', 'string', 'max:50'],
            'order' => ['nullable', 'integer'],
        ]);

        PortfolioSkill::create($validated);
        return back()->with('success', 'Skill added successfully.');
    }

    public function updateSkill(Request $request, $id): RedirectResponse
    {
        $skill = PortfolioSkill::findOrFail($id);
        $validated = $request->validate([
            'name' => ['required', 'string', 'max:100'],
            'category' => ['required', 'string', 'max:50'],
            'level' => ['required', 'integer', 'min:1', 'max:100'],
            'icon' => ['nullable', 'string', 'max:50'],
            'order' => ['nullable', 'integer'],
        ]);

        $skill->update($validated);
        return back()->with('success', 'Skill updated successfully.');
    }

    public function deleteSkill($id): RedirectResponse
    {
        PortfolioSkill::findOrFail($id)->delete();
        return back()->with('success', 'Skill deleted.');
    }

    // Projects CRUD
    public function storeProject(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'title' => ['required', 'string', 'max:150'],
            'category' => ['required', 'string', 'max:50'],
            'description' => ['required', 'string', 'max:2000'],
            'tech_stack' => ['nullable', 'array'],
            'demo_url' => ['nullable', 'string', 'max:255'],
            'repo_url' => ['nullable', 'string', 'max:255'],
            'order' => ['nullable', 'integer'],
        ]);

        PortfolioProject::create($validated);
        return back()->with('success', 'Project created successfully.');
    }

    public function updateProject(Request $request, $id): RedirectResponse
    {
        $project = PortfolioProject::findOrFail($id);
        $validated = $request->validate([
            'title' => ['required', 'string', 'max:150'],
            'category' => ['required', 'string', 'max:50'],
            'description' => ['required', 'string', 'max:2000'],
            'tech_stack' => ['nullable', 'array'],
            'demo_url' => ['nullable', 'string', 'max:255'],
            'repo_url' => ['nullable', 'string', 'max:255'],
            'order' => ['nullable', 'integer'],
        ]);

        $project->update($validated);
        return back()->with('success', 'Project updated successfully.');
    }

    public function deleteProject($id): RedirectResponse
    {
        PortfolioProject::findOrFail($id)->delete();
        return back()->with('success', 'Project deleted.');
    }

    // Experience CRUD
    public function storeExperience(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'role' => ['required', 'string', 'max:120'],
            'company' => ['required', 'string', 'max:120'],
            'period' => ['required', 'string', 'max:60'],
            'location' => ['nullable', 'string', 'max:100'],
            'responsibilities' => ['nullable', 'array'],
            'achievements' => ['nullable', 'array'],
            'is_current' => ['boolean'],
            'order' => ['nullable', 'integer'],
        ]);

        PortfolioExperience::create($validated);
        return back()->with('success', 'Work experience added.');
    }

    public function updateExperience(Request $request, $id): RedirectResponse
    {
        $exp = PortfolioExperience::findOrFail($id);
        $validated = $request->validate([
            'role' => ['required', 'string', 'max:120'],
            'company' => ['required', 'string', 'max:120'],
            'period' => ['required', 'string', 'max:60'],
            'location' => ['nullable', 'string', 'max:100'],
            'responsibilities' => ['nullable', 'array'],
            'achievements' => ['nullable', 'array'],
            'is_current' => ['boolean'],
            'order' => ['nullable', 'integer'],
        ]);

        $exp->update($validated);
        return back()->with('success', 'Work experience updated.');
    }

    public function deleteExperience($id): RedirectResponse
    {
        PortfolioExperience::findOrFail($id)->delete();
        return back()->with('success', 'Experience deleted.');
    }

    // Services CRUD
    public function storeService(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'title' => ['required', 'string', 'max:150'],
            'description' => ['required', 'string', 'max:1000'],
            'icon' => ['nullable', 'string', 'max:50'],
            'features' => ['nullable', 'array'],
            'order' => ['nullable', 'integer'],
        ]);

        PortfolioService::create($validated);
        return back()->with('success', 'Service created.');
    }

    public function updateService(Request $request, $id): RedirectResponse
    {
        $service = PortfolioService::findOrFail($id);
        $validated = $request->validate([
            'title' => ['required', 'string', 'max:150'],
            'description' => ['required', 'string', 'max:1000'],
            'icon' => ['nullable', 'string', 'max:50'],
            'features' => ['nullable', 'array'],
            'order' => ['nullable', 'integer'],
        ]);

        $service->update($validated);
        return back()->with('success', 'Service updated.');
    }

    public function deleteService($id): RedirectResponse
    {
        PortfolioService::findOrFail($id)->delete();
        return back()->with('success', 'Service deleted.');
    }

    // Education CRUD
    public function storeEducation(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'degree' => ['required', 'string', 'max:150'],
            'institution' => ['required', 'string', 'max:150'],
            'period' => ['required', 'string', 'max:60'],
            'grade' => ['nullable', 'string', 'max:60'],
            'points' => ['nullable', 'array'],
            'order' => ['nullable', 'integer'],
        ]);

        PortfolioEducation::create($validated);
        return back()->with('success', 'Education record added.');
    }

    public function updateEducation(Request $request, $id): RedirectResponse
    {
        $edu = PortfolioEducation::findOrFail($id);
        $validated = $request->validate([
            'degree' => ['required', 'string', 'max:150'],
            'institution' => ['required', 'string', 'max:150'],
            'period' => ['required', 'string', 'max:60'],
            'grade' => ['nullable', 'string', 'max:60'],
            'points' => ['nullable', 'array'],
            'order' => ['nullable', 'integer'],
        ]);

        $edu->update($validated);
        return back()->with('success', 'Education record updated.');
    }

    public function deleteEducation($id): RedirectResponse
    {
        PortfolioEducation::findOrFail($id)->delete();
        return back()->with('success', 'Education deleted.');
    }

    // Certifications CRUD
    public function storeCertification(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'title' => ['required', 'string', 'max:150'],
            'issuer' => ['required', 'string', 'max:150'],
            'issue_year' => ['required', 'string', 'max:40'],
            'credential_url' => ['nullable', 'string', 'max:255'],
            'order' => ['nullable', 'integer'],
        ]);

        PortfolioCertification::create($validated);
        return back()->with('success', 'Certification added.');
    }

    public function updateCertification(Request $request, $id): RedirectResponse
    {
        $cert = PortfolioCertification::findOrFail($id);
        $validated = $request->validate([
            'title' => ['required', 'string', 'max:150'],
            'issuer' => ['required', 'string', 'max:150'],
            'issue_year' => ['required', 'string', 'max:40'],
            'credential_url' => ['nullable', 'string', 'max:255'],
            'order' => ['nullable', 'integer'],
        ]);

        $cert->update($validated);
        return back()->with('success', 'Certification updated.');
    }

    public function deleteCertification($id): RedirectResponse
    {
        PortfolioCertification::findOrFail($id)->delete();
        return back()->with('success', 'Certification deleted.');
    }

    // Testimonials CRUD
    public function storeTestimonial(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'client_name' => ['required', 'string', 'max:120'],
            'client_role' => ['required', 'string', 'max:120'],
            'company' => ['nullable', 'string', 'max:120'],
            'quote' => ['required', 'string', 'max:1500'],
            'rating' => ['required', 'integer', 'min:1', 'max:5'],
            'project_name' => ['nullable', 'string', 'max:150'],
            'order' => ['nullable', 'integer'],
        ]);

        PortfolioTestimonial::create($validated);
        return back()->with('success', 'Testimonial added.');
    }

    public function updateTestimonial(Request $request, $id): RedirectResponse
    {
        $item = PortfolioTestimonial::findOrFail($id);
        $validated = $request->validate([
            'client_name' => ['required', 'string', 'max:120'],
            'client_role' => ['required', 'string', 'max:120'],
            'company' => ['nullable', 'string', 'max:120'],
            'quote' => ['required', 'string', 'max:1500'],
            'rating' => ['required', 'integer', 'min:1', 'max:5'],
            'project_name' => ['nullable', 'string', 'max:150'],
            'order' => ['nullable', 'integer'],
        ]);

        $item->update($validated);
        return back()->with('success', 'Testimonial updated.');
    }

    public function deleteTestimonial($id): RedirectResponse
    {
        PortfolioTestimonial::findOrFail($id)->delete();
        return back()->with('success', 'Testimonial deleted.');
    }

    // Message Actions
    public function markMessageRead($id): RedirectResponse
    {
        $message = PortfolioMessage::findOrFail($id);
        $message->update(['is_read' => true]);
        return back()->with('success', 'Message marked as read.');
    }

    public function deleteMessage($id): RedirectResponse
    {
        PortfolioMessage::findOrFail($id)->delete();
        return back()->with('success', 'Message deleted.');
    }
}
