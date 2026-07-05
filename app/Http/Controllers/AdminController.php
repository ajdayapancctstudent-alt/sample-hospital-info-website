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
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use App\Models\Hmo;
use App\Models\SiteSetting;

class AdminController extends Controller
{
    private function uploadPhoto(Request $request, string $field, string $folder): ?string {
        if ($request->hasFile($field)) {
            return $request->file($field)->store("photos/$folder", 'public');
        }
        return null;
    }

    private function uploadMultiplePhotos(Request $request, string $field, string $folder): ?string {
        if ($request->hasFile($field)) {
            $paths = [];
            foreach ($request->file($field) as $file) {
                $paths[] = $file->store("photos/$folder", 'public');
            }
            return implode(',', $paths);
        }
        return null;
    }

    private function deletePhoto(?string $path): void {
        if ($path) Storage::disk('public')->delete($path);
    }

    public function dashboard() {
        return view('admin.dashboard', [
            'tab'            => request('tab', 'mission'),
            'missionVisions' => MissionVision::all(),
            'services'       => Service::latest()->get(),
            'buildings'      => Building::latest()->get(),
            'doctors'        => Doctor::latest()->get(),
            'equipment'      => Equipment::latest()->get(),
            'rooms'          => Room::latest()->get(),
            'directory'      => Directory::latest()->get(),
            'historyEntries' => HistoryEntry::orderBy('year')->get(),
            'founders'       => Founder::latest()->get(),
            'news'           => News::latest()->get(),
            'announcements'  => Announcement::latest()->get(),
            'hmos'           => Hmo::latest()->get(),
            'heroCoverPhoto' => SiteSetting::get('hero_cover_photo'),
        ]);
    }

    // MISSION / VISION
    public function missionStore(Request $request) {
        $data = $request->validate(['type'=>'required','title'=>'required','content'=>'required']);
        MissionVision::updateOrCreate(['type' => $data['type']], $data);
        return back()->with('success', 'Mission/Vision saved!');
    }
    public function missionUpdate(Request $request, MissionVision $mv) {
        $mv->update($request->validate(['title'=>'required','content'=>'required']));
        return back()->with('success', 'Updated!');
    }
    public function missionDestroy(MissionVision $mv) {
        $mv->delete();
        return back()->with('success', 'Deleted!');
    }

    // SERVICES
    public function serviceStore(Request $request) {
        $data = $request->validate(['name'=>'required','icon'=>'required','short_desc'=>'required','full_desc'=>'nullable']);
        $data['photo'] = $this->uploadPhoto($request, 'photo', 'services');
        $data['additional_photos'] = $this->uploadMultiplePhotos($request, 'additional_photos', 'services');
        Service::create($data);
        return back()->with('success', 'Service added!');
    }
    public function serviceUpdate(Request $request, Service $service) {
        $data = $request->validate(['name'=>'required','icon'=>'required','short_desc'=>'required','full_desc'=>'nullable']);
        if ($request->hasFile('photo')) { $this->deletePhoto($service->photo); $data['photo'] = $this->uploadPhoto($request, 'photo', 'services'); }
        if ($request->hasFile('additional_photos')) { $data['additional_photos'] = $this->uploadMultiplePhotos($request, 'additional_photos', 'services'); }
        $service->update($data);
        return back()->with('success', 'Updated!');
    }
    public function serviceDestroy(Service $service) {
        $this->deletePhoto($service->photo);
        $service->delete();
        return back()->with('success', 'Deleted!');
    }

    // BUILDINGS
    public function buildingStore(Request $request) {
        $data = $request->validate(['name'=>'required','description'=>'nullable']);
        $data['photo'] = $this->uploadPhoto($request, 'photo', 'buildings');
        $data['interior_photos'] = $this->uploadMultiplePhotos($request, 'interior_photos', 'buildings');
        Building::create($data);
        return back()->with('success', 'Building added!');
    }
    public function buildingUpdate(Request $request, Building $building) {
        $data = $request->validate(['name'=>'required','description'=>'nullable']);
        if ($request->hasFile('photo')) { $this->deletePhoto($building->photo); $data['photo'] = $this->uploadPhoto($request, 'photo', 'buildings'); }
        if ($request->hasFile('interior_photos')) { $data['interior_photos'] = $this->uploadMultiplePhotos($request, 'interior_photos', 'buildings'); }
        $building->update($data);
        return back()->with('success', 'Updated!');
    }
    public function buildingDestroy(Building $building) {
        $this->deletePhoto($building->photo);
        $building->delete();
        return back()->with('success', 'Deleted!');
    }

    // DOCTORS
    public function doctorStore(Request $request) {
        $data = $request->validate(['name'=>'required','position'=>'required','specialization'=>'nullable','building'=>'nullable']);
        $data['photo'] = $this->uploadPhoto($request, 'photo', 'doctors');
        Doctor::create($data);
        return back()->with('success', 'Doctor added!');
    }
    public function doctorUpdate(Request $request, Doctor $doctor) {
        $data = $request->validate(['name'=>'required','position'=>'required','specialization'=>'nullable','building'=>'nullable']);
        if ($request->hasFile('photo')) { $this->deletePhoto($doctor->photo); $data['photo'] = $this->uploadPhoto($request, 'photo', 'doctors'); }
        $doctor->update($data);
        return back()->with('success', 'Updated!');
    }
    public function doctorDestroy(Doctor $doctor) {
        $this->deletePhoto($doctor->photo);
        $doctor->delete();
        return back()->with('success', 'Deleted!');
    }

    // EQUIPMENT
    public function equipmentStore(Request $request) {
        $data = $request->validate(['name'=>'required','description'=>'nullable','location'=>'nullable']);
        $data['photo'] = $this->uploadPhoto($request, 'photo', 'equipment');
        Equipment::create($data);
        return back()->with('success', 'Equipment added!');
    }
    public function equipmentUpdate(Request $request, Equipment $equipment) {
        $data = $request->validate(['name'=>'required','description'=>'nullable','location'=>'nullable']);
        if ($request->hasFile('photo')) { $this->deletePhoto($equipment->photo); $data['photo'] = $this->uploadPhoto($request, 'photo', 'equipment'); }
        $equipment->update($data);
        return back()->with('success', 'Updated!');
    }
    public function equipmentDestroy(Equipment $equipment) {
        $this->deletePhoto($equipment->photo);
        $equipment->delete();
        return back()->with('success', 'Deleted!');
    }

    // ROOMS
    public function roomStore(Request $request) {
        $data = $request->validate(['name'=>'required','type'=>'required','building'=>'nullable','floor'=>'nullable','description'=>'nullable']);
        $data['photo'] = $this->uploadPhoto($request, 'photo', 'rooms');
        $data['additional_photos'] = $this->uploadMultiplePhotos($request, 'additional_photos', 'rooms');
        Room::create($data);
        return back()->with('success', 'Room added!');
    }
    public function roomUpdate(Request $request, Room $room) {
        $data = $request->validate(['name'=>'required','type'=>'required','building'=>'nullable','floor'=>'nullable','description'=>'nullable']);
        if ($request->hasFile('photo')) { $this->deletePhoto($room->photo); $data['photo'] = $this->uploadPhoto($request, 'photo', 'rooms'); }
        if ($request->hasFile('additional_photos')) { $data['additional_photos'] = $this->uploadMultiplePhotos($request, 'additional_photos', 'rooms'); }
        $room->update($data);
        return back()->with('success', 'Updated!');
    }
    public function roomDestroy(Room $room) {
        $this->deletePhoto($room->photo);
        $room->delete();
        return back()->with('success', 'Deleted!');
    }

    // DIRECTORY
    public function directoryStore(Request $request) {
        $data = $request->validate(['department'=>'required','building'=>'nullable','floor'=>'nullable','room_number'=>'nullable','nurse_station'=>'nullable']);
        Directory::create($data);
        return back()->with('success', 'Entry added!');
    }
    public function directoryUpdate(Request $request, Directory $directory) {
        $data = $request->validate(['department'=>'required','building'=>'nullable','floor'=>'nullable','room_number'=>'nullable','nurse_station'=>'nullable']);
        $directory->update($data);
        return back()->with('success', 'Updated!');
    }
    public function directoryDestroy(Directory $directory) {
        $directory->delete();
        return back()->with('success', 'Deleted!');
    }

    // HISTORY
    public function historyStore(Request $request) {
        $data = $request->validate(['year'=>'required','title'=>'required','content'=>'required']);
        $data['photo'] = $this->uploadPhoto($request, 'photo', 'history');
        HistoryEntry::create($data);
        return back()->with('success', 'Entry added!');
    }
    public function historyUpdate(Request $request, HistoryEntry $history) {
        $data = $request->validate(['year'=>'required','title'=>'required','content'=>'required']);
        if ($request->hasFile('photo')) { $this->deletePhoto($history->photo); $data['photo'] = $this->uploadPhoto($request, 'photo', 'history'); }
        $history->update($data);
        return back()->with('success', 'Updated!');
    }
    public function historyDestroy(HistoryEntry $history) {
        $this->deletePhoto($history->photo);
        $history->delete();
        return back()->with('success', 'Deleted!');
    }

    // FOUNDER
    public function founderStore(Request $request) {
        $data = $request->validate(['name'=>'required','title'=>'nullable','bio'=>'nullable']);
        $data['photo'] = $this->uploadPhoto($request, 'photo', 'founders');
        Founder::create($data);
        return back()->with('success', 'Founder added!');
    }
    public function founderUpdate(Request $request, Founder $founder) {
        $data = $request->validate(['name'=>'required','title'=>'nullable','bio'=>'nullable']);
        if ($request->hasFile('photo')) { $this->deletePhoto($founder->photo); $data['photo'] = $this->uploadPhoto($request, 'photo', 'founders'); }
        $founder->update($data);
        return back()->with('success', 'Updated!');
    }
    public function founderDestroy(Founder $founder) {
        $this->deletePhoto($founder->photo);
        $founder->delete();
        return back()->with('success', 'Deleted!');
    }

    // NEWS
    public function newsStore(Request $request) {
        $data = $request->validate(['title'=>'required','content'=>'required','type'=>'required|in:job,general','date'=>'required']);
        $data['photo'] = $this->uploadPhoto($request, 'photo', 'news');
        News::create($data);
        return back()->with('success', 'News added!');
    }
    public function newsUpdate(Request $request, News $news) {
        $data = $request->validate(['title'=>'required','content'=>'required','type'=>'required|in:job,general','date'=>'required']);
        if ($request->hasFile('photo')) { $this->deletePhoto($news->photo); $data['photo'] = $this->uploadPhoto($request, 'photo', 'news'); }
        $news->update($data);
        return back()->with('success', 'Updated!');
    }
    public function newsDestroy(News $news) {
        $this->deletePhoto($news->photo);
        $news->delete();
        return back()->with('success', 'Deleted!');
    }

    // ANNOUNCEMENTS
    public function announcementStore(Request $request) {
        $data = $request->validate(['title'=>'required','content'=>'required','category'=>'required|in:event,promo,general','date'=>'required']);
        $data['photo'] = $this->uploadPhoto($request, 'photo', 'announcements');
        Announcement::create($data);
        return back()->with('success', 'Announcement added!');
    }
    public function announcementUpdate(Request $request, Announcement $announcement) {
        $data = $request->validate(['title'=>'required','content'=>'required','category'=>'required|in:event,promo,general','date'=>'required']);
        if ($request->hasFile('photo')) { $this->deletePhoto($announcement->photo); $data['photo'] = $this->uploadPhoto($request, 'photo', 'announcements'); }
        $announcement->update($data);
        return back()->with('success', 'Updated!');
    }
    public function announcementDestroy(Announcement $announcement) {
        $this->deletePhoto($announcement->photo);
        $announcement->delete();
        return back()->with('success', 'Deleted!');
    }

    // HMO
    public function hmoStore(Request $request) {
        $data = $request->validate(['name'=>'required','type'=>'nullable']);
        Hmo::create($data);
        return back()->with('success', 'HMO added!');
    }
    public function hmoUpdate(Request $request, Hmo $hmo) {
        $data = $request->validate(['name'=>'required','type'=>'nullable']);
        $hmo->update($data);
        return back()->with('success', 'Updated!');
    }
    public function hmoDestroy(Hmo $hmo) {
        $hmo->delete();
        return back()->with('success', 'Deleted!');
    }

    // SITE SETTINGS
    public function settingsUpdate(Request $request) {
        if ($request->hasFile('hero_cover_photo')) {
            $old = SiteSetting::get('hero_cover_photo');
            if ($old) Storage::disk('public')->delete($old);
            $path = $request->file('hero_cover_photo')->store('photos/settings', 'public');
            SiteSetting::updateOrCreate(['key' => 'hero_cover_photo'], ['value' => $path]);
        }
        if ($request->has('remove_hero_cover')) {
            $old = SiteSetting::get('hero_cover_photo');
            if ($old) Storage::disk('public')->delete($old);
            SiteSetting::where('key', 'hero_cover_photo')->delete();
        }
        return back()->with('success', 'Settings updated!');
    }
}