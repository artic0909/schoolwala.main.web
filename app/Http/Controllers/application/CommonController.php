<?php

namespace App\Http\Controllers\application;

use App\Models\AppBanner;
use App\Models\Board;
use App\Models\Classes;
use App\Models\Story;
use App\Models\Faculty;
use App\Models\FAQ;
use App\Models\AboutUs;
use Illuminate\Http\Request;

class CommonController extends AppController
{
    /**
     * Get active app ad banners for home/my-class carousel.
     */
    public function getAppBanners()
    {
        $banners = AppBanner::where('is_active', true)
            ->orderBy('sort_order', 'asc')
            ->orderBy('id', 'desc')
            ->get()
            ->map(function ($banner) {
                return [
                    'id' => $banner->id,
                    'title' => $banner->title,
                    'image_url' => $banner->image ? asset('storage/' . $banner->image) : null,
                    'link_url' => $banner->link_url,
                    'sort_order' => $banner->sort_order,
                ];
            });

        return $this->sendResponse($banners, 'App banners retrieved successfully.');
    }

    /**
     * Get all boards.
     */
    public function getBoards()
    {
        $boards = Board::orderBy('name')->get();
        return $this->sendResponse($boards, 'Boards retrieved successfully.');
    }

    /**
     * Get all classes with board info (ordered like website registration).
     */
    public function getClasses()
    {
        $classes = Classes::with('board')
            ->leftJoin('boards', 'classes.board_id', '=', 'boards.id')
            ->select('classes.*')
            ->orderByRaw('CASE WHEN classes.board_id IS NULL THEN 1 ELSE 0 END')
            ->orderBy('boards.name', 'asc')
            ->orderBy('classes.id', 'asc')
            ->get();
        return $this->sendResponse($classes, 'Classes retrieved successfully.');
    }

    /**
     * Get Stories.
     */
    public function getStories()
    {
        $stories = Story::with('storyTag')->get();
        return $this->sendResponse($stories, 'Stories retrieved successfully.');
    }

    /**
     * Get Faculties.
     */
    public function getFaculties()
    {
        $faculties = Faculty::all();
        return $this->sendResponse($faculties, 'Faculties retrieved successfully.');
    }

    /**
     * Get FAQs.
     */
    public function getFAQs()
    {
        $faqs = FAQ::all();
        return $this->sendResponse($faqs, 'FAQs retrieved successfully.');
    }

    /**
     * Get About Us content.
     */
    public function getAboutUs()
    {
        $aboutUs = AboutUs::all();
        return $this->sendResponse($aboutUs, 'About Us content retrieved successfully.');
    }

}
