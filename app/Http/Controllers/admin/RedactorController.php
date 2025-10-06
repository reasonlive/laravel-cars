<?php

namespace App\Http\Controllers\admin;

use App\Enums\UserAuto\BodyType;
use App\Http\Controllers\Controller;
use App\Models\AutoBody;
use App\Models\SiteSettings;
use Illuminate\Http\Request;

use App\Models\Pageconstruct;

class RedactorController extends Controller
{
    public function index()
    {
        $pageconstructs = Pageconstruct::all();
        return view('admin.redactor.index',compact('pageconstructs'));
    }

    public function create()
    {
        return view('admin.redactor.add');
    }

    public function store(Request $request)
    {

        $redactor = Pageconstruct::create([
            'name' => $request ->name,
            'slug' => $request->slug,
            'content' => $request->content,
            'meta_title' => $request->meta_title,
            'meta_description' => $request->meta_description,
            'meta_key' => $request->meta_key,
        ]);

        if($redactor)
            return redirect(route('redactor.index'));

        return back();


    }

    public function edit(string $slug)
    {
        $pageconstruct = Pageconstruct::find($slug);
        return view('admin.redactor.edit', compact('pageconstruct'));


    }

    public function update(Request $request, $slug)
    {
        $pageconstruct = Pageconstruct::find($slug);

        $pageconstruct->update([
            'name' => $request->name,
            'slug' => $request->slug,
            'content' => $request->content,
            'meta_title' => $request->meta_title,
            'meta_description' => $request->meta_description,
            'meta_key' => $request->meta_key,
        ]);

        if($pageconstruct)
            return redirect(route('redactor.index'));

        return back();
    }

    public function destroy($slug)
    {
        $pageconstruct = Pageconstruct::find($slug);
        if ($pageconstruct) {
            $pageconstruct->delete();
            return response()->json('true');
        }
        return response()->json('false');
    }
    public function show($id)
    {
    }

    public function siteSettings()
    {
        $settings = SiteSettings::find(1);
        $autoBodies = AutoBody::all();
        return view('admin.redactor.site-settings', compact('settings', 'autoBodies'));
    }

    public function updateSiteSettings(Request $request)
    {
        if (key_exists('settings', $request->all())) {
            $socials = [];
            foreach ($request->all() as $key => $value) {
                if (str_starts_with($key, 'social')) {
                    $pair = explode('_', $key);
                    $socials[$pair[1]] = ['link' => $value];
                }
            }

            if ($settings = SiteSettings::find(1)) {
                $settings->update([
                    'name' => $request->name,
                    'link' => $request->link,
                    'logo' => $request->logo,
                    'favicon' => $request->favicon,
                    'phone' => $request->phone,
                    'address' => $request->address,
                    'email' => $request->email,
                    'social_networks' => $socials,
                ]);
            }
            else {
                $settings = new SiteSettings();
                $settings->name = $request->name;
                $settings->link = $request->link;
                $settings->logo = $request->logo;
                $settings->favicon = $request->favicon;
                $settings->phone = $request->phone;
                $settings->address = $request->address;
                $settings->email = $request->email;
                $settings->social_networks = $socials;

                $settings->save();
            }
        }
        else if (key_exists('auto_body', $request->all())) {
            $autoBody = new AutoBody();
            $autoBody->name = $request->auto_body_name
                ?? $request->auto_body_type
                ? BodyType::getName((int)$request->auto_body_type)
                : '';
            $autoBody->type = (int)$request->auto_body_type;
            $autoBody->image = $request->auto_body_image;
            $autoBody->link = $request->auto_body_link;

            $autoBody->save();
        }
        else if ($bodyId = $request->auto_body_id) {
            $autoBody = AutoBody::find($bodyId);

            $autoBody->update([
                'name' => $request->auto_body_name ?? BodyType::getName((int)$request->auto_body_type),
                'type' => (int)$request->auto_body_type,
                'image' => $request->auto_body_image,
                'link' => $request->auto_body_link,
            ]);
        }

        return redirect(route('redactor.site-settings'));
    }
}
