<?php
namespace App\Http\Controllers;
use App\Models\MissionVision;
use App\Models\Service;
use App\Models\Building;
use App\Models\Doctor;
use App\Models\Equipment;
use App\Models\Room;
use App\Models\Directory;
use App\Models\HistoryEntry;
use App\Models\Founder;
use App\Models\News;
use App\Models\Announcement;
use App\Models\Hmo;
use App\Models\SiteSetting;

class PublicController extends Controller
{
    public function home() {
        return view('public.home', [
            'missionVisions' => MissionVision::all(),
            'services'       => Service::take(6)->get(),
            'buildings'      => Building::take(3)->get(),
            'news'           => News::latest()->take(4)->get(),
            'announcements'  => Announcement::latest()->take(4)->get(),
            'heroCoverPhoto' => SiteSetting::get('hero_cover_photo'),
        ]);
    }
    public function about() {
        return view('public.about', ['missionVisions' => MissionVision::all()]);
    }
    public function services() {
        return view('public.services', ['services' => Service::all()]);
    }
    public function serviceDetail(Service $service) {
        return view('public.service_detail', ['service' => $service]);
    }
    public function facilities() {
        return view('public.facilities', [
            'buildings' => Building::all(),
            'rooms'     => Room::all(),
            'equipment' => Equipment::all(),
            'directory' => Directory::all(),
        ]);
    }
    public function buildingDetail(Building $building) {
        return view('public.building_detail', [
            'building'    => $building,
            'staff'       => Doctor::where('building', $building->name)->get(),
            'rooms'       => Room::where('building', $building->name)->get(),
            'departments' => Directory::where('building', $building->name)->get(),
        ]);
    }
    public function roomDetail(Room $room) {
        return view('public.room_detail', ['room' => $room]);
    }
    public function doctors() {
        return view('public.doctors', ['doctors' => Doctor::all()]);
    }
    public function history() {
        return view('public.history', [
            'entries'  => HistoryEntry::orderBy('year')->get(),
            'founders' => Founder::all(),
        ]);
    }
    public function news() {
        $search = request('search', '');
        $annSearch = request('ann_search', '');
        return view('public.news', [
            'news'          => News::when($search, fn($q) => $q->where('title','like',"%$search%")->orWhere('content','like',"%$search%"))->latest()->get(),
            'announcements' => Announcement::when($annSearch, fn($q) => $q->where('title','like',"%$annSearch%")->orWhere('content','like',"%$annSearch%"))->latest()->get(),
            'search'        => $search,
            'annSearch'     => $annSearch,
        ]);
    }
    public function contact() {
        return view('public.contact');
    }

    public function philhealth() {
        return view('public.philhealth', ['hmos' => Hmo::all()]);
    }
}