<?php

namespace App\Controllers;

use App\Models\FridgeModel;

class Fridges extends BaseController
{
    private FridgeModel $fridgeModel;

    public function initController(\CodeIgniter\HTTP\RequestInterface $request, \CodeIgniter\HTTP\ResponseInterface $response, \Psr\Log\LoggerInterface $logger): void
    {
        parent::initController($request, $response, $logger);
        $this->fridgeModel = new FridgeModel();
    }

    public function index(): string
    {
        return view('fridges/index', [
            'title'   => 'Fridges',
            'fridges' => $this->fridgeModel->orderBy('name')->findAll(),
        ]);
    }

    public function new(): string
    {
        return view('fridges/new', [
            'title'  => 'Add Fridge',
            'fridge' => [],
            'errors' => [],
        ]);
    }

    public function create(): \CodeIgniter\HTTP\RedirectResponse
    {
        $data = $this->request->getPost(['name', 'host_location', 'area', 'status', 'notes']);

        if (! $this->fridgeModel->insert($data)) {
            return redirect()->back()->withInput()->with('errors', $this->fridgeModel->errors());
        }

        return redirect()->to(site_url('fridges'))->with('success', 'Fridge added.');
    }

    public function edit(int $id): string|\CodeIgniter\HTTP\RedirectResponse
    {
        $fridge = $this->fridgeModel->find($id);
        if (! $fridge) {
            return redirect()->to(site_url('fridges'))->with('error', 'Fridge not found.');
        }

        return view('fridges/edit', [
            'title'  => 'Edit Fridge',
            'fridge' => $fridge,
            'errors' => [],
        ]);
    }

    public function update(int $id): \CodeIgniter\HTTP\RedirectResponse
    {
        if (! $this->fridgeModel->find($id)) {
            return redirect()->to(site_url('fridges'))->with('error', 'Fridge not found.');
        }

        $data = $this->request->getPost(['name', 'host_location', 'area', 'status', 'notes']);

        if (! $this->fridgeModel->update($id, $data)) {
            return redirect()->back()->withInput()->with('errors', $this->fridgeModel->errors());
        }

        return redirect()->to(site_url('fridges'))->with('success', 'Fridge updated.');
    }

    public function deactivate(int $id): \CodeIgniter\HTTP\RedirectResponse
    {
        if (! $this->fridgeModel->find($id)) {
            return redirect()->to(site_url('fridges'))->with('error', 'Fridge not found.');
        }

        $this->fridgeModel->update($id, ['active' => 0]);

        return redirect()->to(site_url('fridges'))->with('success', 'Fridge deactivated.');
    }

    public function statusForm(int $id): string|\CodeIgniter\HTTP\RedirectResponse
    {
        $fridge = $this->fridgeModel->find($id);
        if (! $fridge) {
            return redirect()->to(site_url('/'))->with('error', 'Fridge not found.');
        }

        return view('fridges/status_form', [
            'title'  => 'Update Status',
            'fridge' => $fridge,
        ]);
    }

    public function updateStatus(int $id): \CodeIgniter\HTTP\RedirectResponse
    {
        if (! $this->fridgeModel->find($id)) {
            return redirect()->to(site_url('/'))->with('error', 'Fridge not found.');
        }

        $data = [
            'status'          => $this->request->getPost('status'),
            'notes'           => $this->request->getPost('notes'),
            'last_checked_at' => date('Y-m-d H:i:s'),
        ];

        $this->fridgeModel->update($id, $data);

        return redirect()->to(site_url('/'))->with('success', 'Status updated.');
    }
}
