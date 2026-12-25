<?php

namespace App\Http\Controllers;

use App\Models\Action;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class BotFileController extends Controller
{
    public function __construct()
    {
        $this->middleware(['auth', 'role:a,s']);
    }

    private function directory(): string
    {
        return public_path('exp3/bbcbot');
    }

    /** Names of the regular files directly inside the botfiles directory. */
    private function files(): array
    {
        $dir = $this->directory();

        return array_values(array_filter(scandir($dir) ?: [], function ($name) use ($dir) {
            return $name[0] !== '.' && is_file($dir . '/' . $name) && !is_link($dir . '/' . $name);
        }));
    }

    /**
     * Full path of a botfile, or null. Only names from files() are accepted,
     * so nothing outside the botfiles directory can be read or written.
     */
    private function resolve($file): ?string
    {
        if (!is_string($file) || !in_array($file, $this->files(), true)) return null;

        return $this->directory() . '/' . $file;
    }

    public function show_files()
    {
        return view('botfiles', ['files' => array_merge(['Please select a Botfile'], $this->files())]);
    }

    public function update_file(Request $request)
    {
        $payload = json_decode($request->getContent(), true);
        if (!is_array($payload) || !isset($payload['file'], $payload['content'])) {
            return ['status' => false, 'msg' => 'Parameter missing!'];
        }
        $path = $this->resolve($payload['file']);
        if ($path === null) return ['status' => false, 'msg' => 'File not found - not saved!'];
        $content = $payload['content'];
        if (!is_string($content) || $content === '') return ['status' => false, 'msg' => 'File is empty - not saved!'];
        if (file_put_contents($path, $content, LOCK_EX) === false) {
            return ['status' => false, 'msg' => 'File could not be saved!'];
        }
        $action = new Action();
        $action->action = "Botfile " . basename($path) . " updated.";
        $action->reason = $request->input('reason', "n/a");
        $action->user = Auth::id();
        $action->save();
        return ['status' => true, 'msg' => 'BotFile has been saved.'];
    }

    public function get_file(Request $request)
    {
        $payload = json_decode($request->getContent(), true);
        if (!is_array($payload) || !isset($payload['file'])) return ['status' => false, 'msg' => 'Parameter missing!'];
        $path = $this->resolve($payload['file']);
        if ($path === null) return ['status' => false, 'msg' => 'File not found!'];

        return ['status' => true, 'msg' => file_get_contents($path)];
    }
}
