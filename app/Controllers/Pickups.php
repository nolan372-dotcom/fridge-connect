<?php

namespace App\Controllers;

use App\Models\DonationPickupModel;
use App\Models\FridgeModel;
use App\Models\VolunteerModel;

class Pickups extends BaseController
{
    private DonationPickupModel $pickupModel;
    private FridgeModel $fridgeModel;
    private VolunteerModel $volunteerModel;

    public function initController(\CodeIgniter\HTTP\RequestInterface $request, \CodeIgniter\HTTP\ResponseInterface $response, \Psr\Log\LoggerInterface $logger): void
    {
        parent::initController($request, $response, $logger);
        $this->pickupModel    = new DonationPickupModel();
        $this->fridgeModel    = new FridgeModel();
        $this->volunteerModel = new VolunteerModel();
    }

    public function index(): string
    {
        $pickups   = $this->pickupModel->getWithDetails();
        $offered   = array_values(array_filter($pickups, fn($p) => $p['status'] === 'offered'));
        $claimed   = array_values(array_filter($pickups, fn($p) => $p['status'] === 'claimed'));
        $delivered = array_values(array_filter($pickups, fn($p) => $p['status'] === 'delivered'));

        return view('pickups/index', [
            'title'     => 'Donation Pickups',
            'offered'   => $offered,
            'claimed'   => $claimed,
            'delivered' => $delivered,
        ]);
    }

    public function new(): string
    {
        return view('pickups/new', [
            'title'   => 'Offer Pickup',
            'fridges' => $this->fridgeModel->where('active', 1)->orderBy('name')->findAll(),
            'errors'  => [],
        ]);
    }

    public function create(): \CodeIgniter\HTTP\RedirectResponse
    {
        $data              = $this->request->getPost(['donor_name', 'donor_type', 'pickup_location', 'food_description', 'fridge_id', 'notes']);
        $data['fridge_id'] = $data['fridge_id'] ?: null;
        $data['status']    = 'offered';

        if (! $this->pickupModel->insert($data)) {
            return redirect()->back()->withInput()->with('errors', $this->pickupModel->errors());
        }

        return redirect()->to(site_url('pickups'))->with('success', 'Pickup offer posted.');
    }

    public function claimForm(int $id): string|\CodeIgniter\HTTP\RedirectResponse
    {
        $pickup = $this->pickupModel->find($id);
        if (! $pickup || $pickup['status'] !== 'offered') {
            return redirect()->to(site_url('pickups'))->with('error', 'Pickup is not available to claim.');
        }

        $volunteers = $this->volunteerModel->where('status', 'active')->orderBy('name')->findAll();
        if (empty($volunteers)) {
            return redirect()->to(site_url('volunteers/new'))
                ->with('error', 'Add at least one active volunteer before claiming pickups.');
        }

        return view('pickups/claim', [
            'title'      => 'Claim Pickup',
            'pickup'     => $pickup,
            'volunteers' => $volunteers,
        ]);
    }

    public function claim(int $id): \CodeIgniter\HTTP\RedirectResponse
    {
        $pickup = $this->pickupModel->find($id);
        if (! $pickup || $pickup['status'] !== 'offered') {
            return redirect()->to(site_url('pickups'))->with('error', 'Pickup is not available to claim.');
        }

        $volunteerId = (int) $this->request->getPost('volunteer_id');
        $volunteer   = $volunteerId ? $this->volunteerModel->find($volunteerId) : null;

        if (! $volunteer) {
            return redirect()->back()->withInput()->with('error', 'Please select a volunteer.');
        }

        $this->pickupModel->update($id, [
            'status'     => 'claimed',
            'claimed_by' => $volunteerId,
        ]);

        return redirect()->to(site_url('pickups'))->with('success', "Pickup claimed by {$volunteer['name']}.");
    }

    public function deliverForm(int $id): string|\CodeIgniter\HTTP\RedirectResponse
    {
        $pickup = $this->pickupModel->find($id);
        if (! $pickup || $pickup['status'] !== 'claimed') {
            return redirect()->to(site_url('pickups'))->with('error', 'Only claimed pickups can be marked delivered.');
        }

        return view('pickups/deliver', [
            'title'  => 'Mark Delivered',
            'pickup' => $pickup,
            'fridge' => $pickup['fridge_id'] ? $this->fridgeModel->find($pickup['fridge_id']) : null,
        ]);
    }

    public function deliver(int $id): \CodeIgniter\HTTP\RedirectResponse
    {
        $pickup = $this->pickupModel->find($id);
        if (! $pickup || $pickup['status'] !== 'claimed') {
            return redirect()->to(site_url('pickups'))->with('error', 'Only claimed pickups can be marked delivered.');
        }

        $this->pickupModel->update($id, [
            'status'       => 'delivered',
            'completed_at' => date('Y-m-d H:i:s'),
        ]);

        if ($pickup['fridge_id'] && $this->request->getPost('bump_fridge') === '1') {
            $this->fridgeModel->update($pickup['fridge_id'], [
                'status'          => 'stocked',
                'last_checked_at' => date('Y-m-d H:i:s'),
            ]);
            $fridgeName = $this->fridgeModel->find($pickup['fridge_id'])['name'] ?? 'the fridge';
            return redirect()->to(site_url('pickups'))
                ->with('success', "Delivered and {$fridgeName} marked as stocked.");
        }

        return redirect()->to(site_url('pickups'))->with('success', 'Pickup marked as delivered.');
    }
}
