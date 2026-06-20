<?php

namespace App\Controllers;

use App\Models\VolunteerModel;

class Volunteers extends BaseController
{
    private VolunteerModel $volunteerModel;

    public function initController(\CodeIgniter\HTTP\RequestInterface $request, \CodeIgniter\HTTP\ResponseInterface $response, \Psr\Log\LoggerInterface $logger): void
    {
        parent::initController($request, $response, $logger);
        $this->volunteerModel = new VolunteerModel();
    }

    public function index(): string
    {
        return view('volunteers/index', [
            'title'      => 'Volunteers',
            'volunteers' => $this->volunteerModel->orderBy('name')->findAll(),
        ]);
    }

    public function new(): string
    {
        return view('volunteers/new', [
            'title'     => 'Add Volunteer',
            'volunteer' => [],
            'errors'    => [],
        ]);
    }

    public function create(): \CodeIgniter\HTTP\RedirectResponse
    {
        $data = $this->request->getPost(['name', 'email', 'phone', 'status', 'notes']);

        if (! $this->volunteerModel->insert($data)) {
            return redirect()->back()->withInput()->with('errors', $this->volunteerModel->errors());
        }

        return redirect()->to(site_url('volunteers'))->with('success', 'Volunteer added.');
    }

    public function edit(int $id): string|\CodeIgniter\HTTP\RedirectResponse
    {
        $volunteer = $this->volunteerModel->find($id);
        if (! $volunteer) {
            return redirect()->to(site_url('volunteers'))->with('error', 'Volunteer not found.');
        }

        return view('volunteers/edit', [
            'title'     => 'Edit Volunteer',
            'volunteer' => $volunteer,
            'errors'    => [],
        ]);
    }

    public function update(int $id): \CodeIgniter\HTTP\RedirectResponse
    {
        if (! $this->volunteerModel->find($id)) {
            return redirect()->to(site_url('volunteers'))->with('error', 'Volunteer not found.');
        }

        $data = $this->request->getPost(['name', 'email', 'phone', 'status', 'notes']);

        if (! $this->volunteerModel->update($id, $data)) {
            return redirect()->back()->withInput()->with('errors', $this->volunteerModel->errors());
        }

        return redirect()->to(site_url('volunteers'))->with('success', 'Volunteer updated.');
    }
}
