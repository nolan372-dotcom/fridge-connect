<?php

namespace App\Controllers;

use App\Models\TaskModel;
use App\Models\FridgeModel;
use App\Models\VolunteerModel;

class Tasks extends BaseController
{
    private TaskModel $taskModel;
    private FridgeModel $fridgeModel;
    private VolunteerModel $volunteerModel;

    public function initController(\CodeIgniter\HTTP\RequestInterface $request, \CodeIgniter\HTTP\ResponseInterface $response, \Psr\Log\LoggerInterface $logger): void
    {
        parent::initController($request, $response, $logger);
        $this->taskModel      = new TaskModel();
        $this->fridgeModel    = new FridgeModel();
        $this->volunteerModel = new VolunteerModel();
    }

    public function index(): string
    {
        $tasks   = $this->taskModel->getWithDetails();
        $open    = array_values(array_filter($tasks, fn($t) => $t['status'] === 'open'));
        $claimed = array_values(array_filter($tasks, fn($t) => $t['status'] === 'claimed'));
        $done    = array_values(array_filter($tasks, fn($t) => $t['status'] === 'done'));

        return view('tasks/index', [
            'title'   => 'Tasks',
            'open'    => $open,
            'claimed' => $claimed,
            'done'    => $done,
        ]);
    }

    public function new(): string
    {
        return view('tasks/new', [
            'title'   => 'New Task',
            'fridges' => $this->fridgeModel->where('active', 1)->orderBy('name')->findAll(),
            'errors'  => [],
        ]);
    }

    public function create(): \CodeIgniter\HTTP\RedirectResponse
    {
        $data           = $this->request->getPost(['fridge_id', 'type', 'description', 'notes']);
        $data['status'] = 'open';

        if (! $this->taskModel->insert($data)) {
            return redirect()->back()->withInput()->with('errors', $this->taskModel->errors());
        }

        return redirect()->to(site_url('tasks'))->with('success', 'Task posted.');
    }

    public function claimForm(int $id): string|\CodeIgniter\HTTP\RedirectResponse
    {
        $task = $this->taskModel->find($id);
        if (! $task || $task['status'] !== 'open') {
            return redirect()->to(site_url('tasks'))->with('error', 'Task is not available to claim.');
        }

        $fridge              = $this->fridgeModel->find($task['fridge_id']);
        $task['fridge_name'] = $fridge['name'] ?? '—';

        $volunteers = $this->volunteerModel->where('status', 'active')->orderBy('name')->findAll();
        if (empty($volunteers)) {
            return redirect()->to(site_url('volunteers/new'))
                ->with('error', 'Add at least one active volunteer before claiming tasks.');
        }

        return view('tasks/claim', [
            'title'      => 'Claim Task',
            'task'       => $task,
            'volunteers' => $volunteers,
        ]);
    }

    public function claim(int $id): \CodeIgniter\HTTP\RedirectResponse
    {
        $task = $this->taskModel->find($id);
        if (! $task || $task['status'] !== 'open') {
            return redirect()->to(site_url('tasks'))->with('error', 'Task is not available to claim.');
        }

        $volunteerId = (int) $this->request->getPost('volunteer_id');
        $volunteer   = $volunteerId ? $this->volunteerModel->find($volunteerId) : null;

        if (! $volunteer) {
            return redirect()->back()->withInput()->with('error', 'Please select a volunteer.');
        }

        $this->taskModel->update($id, [
            'status'     => 'claimed',
            'claimed_by' => $volunteerId,
        ]);

        return redirect()->to(site_url('tasks'))->with('success', "Task claimed by {$volunteer['name']}.");
    }

    public function complete(int $id): \CodeIgniter\HTTP\RedirectResponse
    {
        $task = $this->taskModel->find($id);
        if (! $task || $task['status'] !== 'claimed') {
            return redirect()->to(site_url('tasks'))->with('error', 'Only in-progress tasks can be marked done.');
        }

        $this->taskModel->update($id, [
            'status'       => 'done',
            'completed_at' => date('Y-m-d H:i:s'),
        ]);

        return redirect()->to(site_url('tasks'))->with('success', 'Task marked as done.');
    }
}
