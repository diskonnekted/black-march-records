<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Setting;
use Illuminate\Http\Request;

class SettingController extends Controller
{
    public function index()
    {
        $siteName = Setting::getValue('site_name', 'Black March');
        $whatsappNumber = Setting::getValue('whatsapp_number', '6281328128315');
        $socialLinks = Setting::getValue('social_links', [
            'instagram' => '',
            'discogs' => '',
            'tokopedia' => ''
        ]);
        $themeConfig = Setting::getValue('theme_config', [
            'glow' => true,
            'accents' => '#8b0000',
            'particles' => true,
            'tagline' => 'Where antiquity meets darkness'
        ]);
        $seoMeta = Setting::getValue('seo_meta', [
            'description' => '',
            'keywords' => ''
        ]);
        $inlineBanner = Setting::getValue('inline_banner', [
            'image' => '',
            'link' => '',
            'alt' => '',
            'is_active' => false
        ]);
        $sidebarBanner = Setting::getValue('sidebar_banner', [
            'image' => '',
            'link' => '',
            'alt' => '',
            'is_active' => false
        ]);

        return view('admin.settings.index', compact(
            'siteName',
            'whatsappNumber',
            'socialLinks',
            'themeConfig',
            'seoMeta',
            'inlineBanner',
            'sidebarBanner'
        ));
    }

    public function update(Request $request)
    {
        $request->validate([
            'site_name' => 'required|string|max:255',
            'whatsapp_number' => 'required|string|max:20',
            'social_links' => 'nullable|array',
            'theme_config' => 'nullable|array',
            'seo_meta' => 'nullable|array',
            'inline_banner' => 'nullable|array',
        ]);

        Setting::setValue('site_name', $request->input('site_name'));
        Setting::setValue('whatsapp_number', $request->input('whatsapp_number'));
        Setting::setValue('social_links', $request->input('social_links', []));
        Setting::setValue('theme_config', array_merge([
            'glow' => false,
            'accents' => '#8b0000',
            'particles' => false,
            'tagline' => 'Where antiquity meets darkness'
        ], $request->input('theme_config', [])));
        Setting::setValue('seo_meta', $request->input('seo_meta', []));
        
        $bannerConfig = $request->input('inline_banner', []);
        
        if ($request->hasFile('inline_banner_file') && $request->file('inline_banner_file')->isValid()) {
            $file = $request->file('inline_banner_file');
            $filename = 'banner_' . time() . '.' . $file->getClientOriginalExtension();
            $file->move(public_path('uploads'), $filename);
            $bannerConfig['image'] = '/uploads/' . $filename;
        }

        $bannerConfig['is_active'] = isset($bannerConfig['is_active']);
        Setting::setValue('inline_banner', $bannerConfig);

        // Sidebar Banner
        $sidebarConfig = $request->input('sidebar_banner', []);
        
        if ($request->hasFile('sidebar_banner_file') && $request->file('sidebar_banner_file')->isValid()) {
            $file = $request->file('sidebar_banner_file');
            $filename = 'sidebar_banner_' . time() . '.' . $file->getClientOriginalExtension();
            $file->move(public_path('uploads'), $filename);
            $sidebarConfig['image'] = '/uploads/' . $filename;
        }

        $sidebarConfig['is_active'] = isset($sidebarConfig['is_active']);
        Setting::setValue('sidebar_banner', $sidebarConfig);

        return redirect()->route('admin.settings.index')->with('success', 'Pengaturan berhasil diperbarui.');
    }
}
