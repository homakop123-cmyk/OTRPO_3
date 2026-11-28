<?php

namespace App\Http\Controllers;

use App\Models\Locomotive;
use Illuminate\Http\Request;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Gate;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;
use Intervention\Image\Laravel\Facades\Image;
use Intervention\Image\Encoders\JpegEncoder;

class LocomotiveController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $locomotives = Locomotive::all();

        return view('locomotives.index', ['locomotives' => $locomotives]);
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        return view('locomotives.create', ['locomotive' => new Locomotive]);
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $request->validate([
            'name' => 'required|max:255',
            'type' => 'required|max:255',
            'description' => 'required',
            'characteristics' => 'nullable',
            'details' => 'nullable',
            'production_start' => 'nullable|date',
            'image' => 'nullable|image|max:2048',
        ]);

        $locomotive = new Locomotive($request->only([
            'name', 'type', 'description', 'characteristics', 'details', 'production_start',
        ]));

        $locomotive->user_id = $request->user()->id;

        if ($request->hasFile('image')) {
            $locomotive->image = $this->saveImage($request->file('image'));
        }

        $locomotive->save();

        return redirect()->route('locomotives.index')->with('status', 'Локомотив добавлен');
    }

    /**
     * Display the specified resource.
     */
    public function show(Request $request, Locomotive $locomotive)
    {
        // Для модального окна (AJAX-запрос) отдаём только содержимое окна
        if ($request->ajax()) {
            return view('locomotives.modal', ['locomotive' => $locomotive]);
        }

        $comments = $locomotive->comments()->with('user')->latest()->get();

        return view('locomotives.show', ['locomotive' => $locomotive, 'comments' => $comments]);
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(Locomotive $locomotive)
    {
        Gate::authorize('update-locomotive', $locomotive);

        return view('locomotives.edit', ['locomotive' => $locomotive]);
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, Locomotive $locomotive)
    {
        Gate::authorize('update-locomotive', $locomotive);

        $request->validate([
            'name' => 'required|max:255',
            'type' => 'required|max:255',
            'description' => 'required',
            'characteristics' => 'nullable',
            'details' => 'nullable',
            'production_start' => 'nullable|date',
            'image' => 'nullable|image|max:2048',
        ]);

        $locomotive->fill($request->only([
            'name', 'type', 'description', 'characteristics', 'details', 'production_start',
        ]));

        if ($request->hasFile('image')) {
            if ($locomotive->image) {
                Storage::disk('public')->delete($locomotive->image);
            }

            $locomotive->image = $this->saveImage($request->file('image'));
        }

        $locomotive->save();

        return redirect()->route('locomotives.index')->with('status', 'Локомотив обновлён');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Locomotive $locomotive)
    {
        Gate::authorize('delete-locomotive', $locomotive);

        $locomotive->delete();

        return back()->with('status', 'Локомотив удалён');
    }

    /**
     * Restore the specified soft deleted resource (только администратор).
     */
    public function restore(Locomotive $locomotive)
    {
        Gate::authorize('restore-locomotive');

        $locomotive->restore();

        return back()->with('status', 'Локомотив восстановлен');
    }

    /**
     * Permanently remove the specified resource (только администратор).
     */
    public function forceDelete(Locomotive $locomotive)
    {
        Gate::authorize('force-delete-locomotive', $locomotive);

        if ($locomotive->image) {
            Storage::disk('public')->delete($locomotive->image);
        }

        $locomotive->forceDelete();

        return back()->with('status', 'Локомотив удалён навсегда');
    }
    
    /**
     * Лента: новые локомотивы друзей по дате создания.
     */
    public function feed(Request $request)
    {
        $locomotives = Locomotive::whereIn('user_id', $request->user()->friends()->pluck('users.id'))
            ->latest()
            ->get();

        return view('locomotives.feed', ['locomotives' => $locomotives]);
    }

    // Сохраняет картинку в storage/app/public/locomotives, размер под карточку 600x300
    private function saveImage(UploadedFile $file): string
    {
        $path = 'locomotives/'.Str::random(20).'.jpg';

        $image = Image::decodePath($file->getRealPath())
            ->cover(600, 300)
            ->encode(new JpegEncoder(quality: 90));

        Storage::disk('public')->put($path, $image->toString());

        return $path;
    }
}
