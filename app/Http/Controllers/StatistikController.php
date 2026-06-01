<?php

namespace App\Http\Controllers;

class StatistikController extends Controller
{
    public function index()
    {
        $stats = [
            'reach'       => ['value' => '48.200', 'label' => 'Total Reach',        'icon' => 'eye',         'growth' => '+12%', 'up' => true],
            'engagement'  => ['value' => '6,8%',   'label' => 'Engagement Rate',    'icon' => 'heart',       'growth' => '+1,2%','up' => true],
            'konten'      => ['value' => '19',      'label' => 'Konten Dipublikasi', 'icon' => 'photo',       'growth' => '+4',   'up' => true],
            'followers'   => ['value' => '+342',    'label' => 'Follower Baru',      'icon' => 'users',       'growth' => '+18%', 'up' => true],
            'impressi'    => ['value' => '124.500', 'label' => 'Total Impresi',      'icon' => 'chart-bar',   'growth' => '+9%',  'up' => true],
            'saves'       => ['value' => '1.870',   'label' => 'Total Saves',        'icon' => 'bookmark',    'growth' => '-3%',  'up' => false],
        ];

        $konten = [
            ['tgl' => '1 Jun 2025',  'judul' => 'Menu Baru: Es Kopi Susu Gula Aren',        'jenis' => 'Feed IG',      'reach' => '4.200',  'like' => '312', 'komen' => '28'],
            ['tgl' => '3 Jun 2025',  'judul' => 'Behind the Scene Barista',                 'jenis' => 'Reels',        'reach' => '9.800',  'like' => '876', 'komen' => '54'],
            ['tgl' => '6 Jun 2025',  'judul' => 'Promo Weekend: Beli 2 Gratis 1',           'jenis' => 'Story + Feed', 'reach' => '3.100',  'like' => '201', 'komen' => '12'],
            ['tgl' => '10 Jun 2025', 'judul' => 'Tips Pilih Kopi Sesuai Mood',              'jenis' => 'Carousel',     'reach' => '6.500',  'like' => '543', 'komen' => '67'],
            ['tgl' => '14 Jun 2025', 'judul' => 'Customer Spotlight — Pelanggan Setia',     'jenis' => 'Feed IG',      'reach' => '2.900',  'like' => '189', 'komen' => '31'],
            ['tgl' => '18 Jun 2025', 'judul' => 'Proses Roasting Biji Kopi Lokal',          'jenis' => 'Reels',        'reach' => '12.400', 'like' => '1.102','komen' => '88'],
            ['tgl' => '22 Jun 2025', 'judul' => 'Menu Ramadhan: Kurma Latte Special',       'jenis' => 'Feed IG',      'reach' => '3.800',  'like' => '287', 'komen' => '19'],
            ['tgl' => '26 Jun 2025', 'judul' => 'Throwback: 1 Tahun Kedai Kopi Nusantara', 'jenis' => 'Carousel',     'reach' => '5.500',  'like' => '690', 'komen' => '103'],
        ];

        $bulan = [
            ['nama' => 'Jan', 'reach' => 22000, 'followers' => 180],
            ['nama' => 'Feb', 'reach' => 28000, 'followers' => 210],
            ['nama' => 'Mar', 'reach' => 31000, 'followers' => 245],
            ['nama' => 'Apr', 'reach' => 39000, 'followers' => 290],
            ['nama' => 'Mei', 'reach' => 43000, 'followers' => 315],
            ['nama' => 'Jun', 'reach' => 48200, 'followers' => 342],
        ];

        return view('layouts.statistik', compact('stats', 'konten', 'bulan'));
    }
}
