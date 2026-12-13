<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\Admin\ClientRequest;
use App\Models\Client;
use App\Support\ImageStore;
use Illuminate\Contracts\View\View;
use Illuminate\Http\RedirectResponse;

class ClientController extends Controller
{
    // Logos render at most 53px tall; raster logos are stored at 2x (106px).
    private const LOGO_MAX_HEIGHT = 106;

    public function index(): View
    {
        return view('admin.clients.index', [
            'clients' => Client::ordered()->paginate(config('admin.per_page')),
        ]);
    }

    public function create(): View
    {
        return view('admin.clients.form', ['client' => new Client(['is_active' => true])]);
    }

    public function store(ClientRequest $request): RedirectResponse
    {
        $data = $request->safe()->except('logo');
        $data['logo'] = ImageStore::store($request->file('logo'), 'clients', 600, self::LOGO_MAX_HEIGHT, 90, $data['name']);

        $client = Client::create($data);

        return redirect()->route('admin.clients.index')->with('status', "Client “{$client->name}” created.");
    }

    public function edit(Client $client): View
    {
        return view('admin.clients.form', ['client' => $client]);
    }

    public function update(ClientRequest $request, Client $client): RedirectResponse
    {
        $data = $request->safe()->except('logo');
        if ($request->hasFile('logo')) {
            $data['logo'] = ImageStore::store($request->file('logo'), 'clients', 600, self::LOGO_MAX_HEIGHT, 90, $data['name']);
        }

        $client->update($data);

        return redirect()->route('admin.clients.index')->with('status', "Client “{$client->name}” updated.");
    }

    public function destroy(Client $client): RedirectResponse
    {
        $client->delete();

        return redirect()->route('admin.clients.index')->with('status', "Client “{$client->name}” deleted.");
    }
}
