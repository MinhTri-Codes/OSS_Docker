<?php

namespace App\Http\Controllers;

use App\Models\Tour;
use Illuminate\Http\Request;

class PageController extends Controller
{
    public function home() {
        // Lấy 3 tour mới nhất cho trang chủ
        $featuredTours = Tour::latest()->take(3)->get();
        return view('pages.home', compact('featuredTours'));
    }

    public function tours() {
        $tours = Tour::paginate(9); // Phân trang 9 tour mỗi trang
        return view('pages.tours', compact('tours'));
    }

    public function tourDetail($id) {
        $tour = Tour::findOrFail($id);
        return view('pages.tour_detail', compact('tour'));
    }

    // Các trang tĩnh (Static Pages)
    public function about() { return view('pages.about'); }
    public function contact() { return view('pages.contact'); }
    public function blog() { return view('pages.blog'); }
    public function gallery() { return view('pages.gallery'); }
    public function services() { return view('pages.services'); }
    public function faq() { return view('pages.faq'); }
    public function testimonials() { return view('pages.testimonials'); }
    public function pricing() { return view('pages.pricing'); }
}