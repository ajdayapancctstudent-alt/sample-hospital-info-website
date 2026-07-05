@php $activeTab = $tab; @endphp
@extends('admin.layout')

@section('panels')

{{-- MISSION / VISION --}}
<div class="section-panel" id="panel-mission">
    <h4 class="mb-4"><i class="bi bi-heart me-2 text-success"></i>Mission & Vision</h4>

    @foreach([['mission','Mission'],['vision','Vision']] as [$type,$label])
    @php $item = $missionVisions->where('type',$type)->first(); @endphp
    <div class="card mb-4">
        <div class="card-header">{{ $label }}</div>
        <div class="card-body">
            @if($item)
            <form method="POST" action="{{ route('admin.mission.update', $item) }}">
                @csrf @method('PUT')
                <div class="mb-2">
                    <label class="form-label fw-semibold">Title</label>
                    <input type="text" name="title" class="form-control" value="{{ $item->title }}" required>
                </div>
                <div class="mb-3">
                    <label class="form-label fw-semibold">Content</label>
                    <textarea name="content" class="form-control" rows="4" required>{{ $item->content }}</textarea>
                </div>
                <div class="d-flex gap-2">
                    <button class="btn btn-primary btn-sm"><i class="bi bi-save me-1"></i>Save</button>
                </div>
            </form>
            <form method="POST" action="{{ route('admin.mission.destroy', $item) }}" class="mt-2">
                @csrf @method('DELETE')
                <button class="btn btn-danger btn-sm" onclick="return confirm('Delete?')">
                    <i class="bi bi-trash me-1"></i>Delete
                </button>
            </form>
            @else
            <form method="POST" action="{{ route('admin.mission.store') }}">
                @csrf
                <input type="hidden" name="type" value="{{ $type }}">
                <div class="mb-2">
                    <label class="form-label fw-semibold">Title</label>
                    <input type="text" name="title" class="form-control" placeholder="{{ $label }} title" required>
                </div>
                <div class="mb-3">
                    <label class="form-label fw-semibold">Content</label>
                    <textarea name="content" class="form-control" rows="4" required></textarea>
                </div>
                <button class="btn btn-primary btn-sm"><i class="bi bi-plus-circle me-1"></i>Add {{ $label }}</button>
            </form>
            @endif
        </div>
    </div>
    @endforeach
</div>

{{-- SERVICES --}}
<div class="section-panel" id="panel-services">
    <h4 class="mb-4"><i class="bi bi-activity me-2 text-success"></i>Services</h4>
    <div class="card mb-4">
        <div class="card-header">Add New Service</div>
        <div class="card-body">
            <form method="POST" action="{{ route('admin.services.store') }}" enctype="multipart/form-data">
                @csrf
                <div class="row g-2">
                    <div class="col-md-4">
                        <label class="form-label fw-semibold">Name *</label>
                        <input type="text" name="name" class="form-control" required>
                    </div>
                    <div class="col-md-3">
                        <label class="form-label fw-semibold">Icon Name</label>
                        <input type="text" name="icon" class="form-control" value="Stethoscope">
                    </div>
                    <div class="col-md-5">
                        <label class="form-label fw-semibold">Short Description *</label>
                        <input type="text" name="short_desc" class="form-control" required>
                    </div>
                    <div class="col-12">
                        <label class="form-label fw-semibold">Full Description</label>
                        <textarea name="full_desc" class="form-control" rows="3"></textarea>
                    </div>
                    <div class="col-md-6">
                        <label class="form-label fw-semibold">Main Photo</label>
                        <input type="file" name="photo" class="form-control" accept="image/*">
                    </div>
                    <div class="col-md-6">
                        <label class="form-label fw-semibold">Additional Photos</label>
                        <input type="file" name="additional_photos[]" class="form-control" accept="image/*" multiple>
                    </div>
                </div>
                <button class="btn btn-primary mt-3 btn-sm"><i class="bi bi-plus-circle me-1"></i>Add Service</button>
            </form>
        </div>
    </div>
    @foreach($services as $service)
    <div class="card mb-3">
        <div class="card-body">
            <form method="POST" action="{{ route('admin.services.update', $service) }}" enctype="multipart/form-data">
                @csrf @method('PUT')
                <div class="row g-2">
                    @if($service->photo)
                    <div class="col-auto">
                        <img src="{{ Storage::url($service->photo) }}" class="thumb">
                    </div>
                    @endif
                    <div class="col-md-3">
                        <input type="text" name="name" class="form-control form-control-sm" value="{{ $service->name }}" required placeholder="Name">
                    </div>
                    <div class="col-md-2">
                        <input type="text" name="icon" class="form-control form-control-sm" value="{{ $service->icon }}" placeholder="Icon">
                    </div>
                    <div class="col-md-4">
                        <input type="text" name="short_desc" class="form-control form-control-sm" value="{{ $service->short_desc }}" required placeholder="Short desc">
                    </div>
                    <div class="col-12">
                        <textarea name="full_desc" class="form-control form-control-sm" rows="2" placeholder="Full description">{{ $service->full_desc }}</textarea>
                    </div>
                    <div class="col-md-4">
                        <label class="form-label small">Replace Photo</label>
                        <input type="file" name="photo" class="form-control form-control-sm" accept="image/*">
                    </div>
                    <div class="col-md-4">
                        <label class="form-label small">Add More Photos</label>
                        <input type="file" name="additional_photos[]" class="form-control form-control-sm" accept="image/*" multiple>
                    </div>
                    <div class="col-12 d-flex gap-2">
                        <button class="btn btn-primary btn-sm"><i class="bi bi-save me-1"></i>Update</button>
                    </div>
                </div>
            </form>
            <form method="POST" action="{{ route('admin.services.destroy', $service) }}" class="mt-2">
                @csrf @method('DELETE')
                <button class="btn btn-danger btn-sm" onclick="return confirm('Delete {{ $service->name }}?')">
                    <i class="bi bi-trash me-1"></i>Delete
                </button>
            </form>
        </div>
    </div>
    @endforeach
</div>

{{-- BUILDINGS --}}
<div class="section-panel" id="panel-buildings">
    <h4 class="mb-4"><i class="bi bi-building me-2 text-success"></i>Buildings</h4>
    <div class="card mb-4">
        <div class="card-header">Add New Building</div>
        <div class="card-body">
            <form method="POST" action="{{ route('admin.buildings.store') }}" enctype="multipart/form-data">
                @csrf
                <div class="row g-2">
                    <div class="col-md-4">
                        <label class="form-label fw-semibold">Name *</label>
                        <input type="text" name="name" class="form-control" required>
                    </div>
                    <div class="col-md-8">
                        <label class="form-label fw-semibold">Description</label>
                        <textarea name="description" class="form-control" rows="2"></textarea>
                    </div>
                    <div class="col-md-6">
                        <label class="form-label fw-semibold">Exterior Photo</label>
                        <input type="file" name="photo" class="form-control" accept="image/*">
                    </div>
                    <div class="col-md-6">
                        <label class="form-label fw-semibold">Interior Photos</label>
                        <input type="file" name="interior_photos[]" class="form-control" accept="image/*" multiple>
                    </div>
                </div>
                <button class="btn btn-primary mt-3 btn-sm"><i class="bi bi-plus-circle me-1"></i>Add Building</button>
            </form>
        </div>
    </div>
    <div class="row g-3">
        @foreach($buildings as $building)
        <div class="col-md-6">
            <div class="card h-100">
                @if($building->photo)
                <img src="{{ Storage::url($building->photo) }}" class="card-img-top" style="height:160px;object-fit:cover;">
                @endif
                <div class="card-body">
                    <form method="POST" action="{{ route('admin.buildings.update', $building) }}" enctype="multipart/form-data">
                        @csrf @method('PUT')
                        <div class="mb-2">
                            <input type="text" name="name" class="form-control form-control-sm" value="{{ $building->name }}" required>
                        </div>
                        <div class="mb-2">
                            <textarea name="description" class="form-control form-control-sm" rows="2">{{ $building->description }}</textarea>
                        </div>
                        <div class="mb-2">
                            <label class="form-label small">Replace Exterior Photo</label>
                            <input type="file" name="photo" class="form-control form-control-sm" accept="image/*">
                        </div>
                        <div class="mb-3">
                            <label class="form-label small">Add Interior Photos</label>
                            <input type="file" name="interior_photos[]" class="form-control form-control-sm" accept="image/*" multiple>
                        </div>
                        <button class="btn btn-primary btn-sm"><i class="bi bi-save me-1"></i>Update</button>
                    </form>
                    <form method="POST" action="{{ route('admin.buildings.destroy', $building) }}" class="mt-2">
                        @csrf @method('DELETE')
                        <button class="btn btn-danger btn-sm" onclick="return confirm('Delete?')">
                            <i class="bi bi-trash me-1"></i>Delete
                        </button>
                    </form>
                </div>
            </div>
        </div>
        @endforeach
    </div>
</div>

{{-- DOCTORS --}}
<div class="section-panel" id="panel-doctors">
    <h4 class="mb-4"><i class="bi bi-people me-2 text-success"></i>Doctors & Staff</h4>
    <div class="card mb-4">
        <div class="card-header">Add New Doctor/Staff</div>
        <div class="card-body">
            <form method="POST" action="{{ route('admin.doctors.store') }}" enctype="multipart/form-data">
                @csrf
                <div class="row g-2">
                    <div class="col-md-3">
                        <label class="form-label fw-semibold">Name *</label>
                        <input type="text" name="name" class="form-control" required>
                    </div>
                    <div class="col-md-3">
                        <label class="form-label fw-semibold">Position *</label>
                        <input type="text" name="position" class="form-control" required>
                    </div>
                    <div class="col-md-3">
                        <label class="form-label fw-semibold">Specialization</label>
                        <input type="text" name="specialization" class="form-control">
                    </div>
                    <div class="col-md-3">
                        <label class="form-label fw-semibold">Building</label>
                        <select name="building" class="form-select">
                            <option value="">-- None --</option>
                            @foreach($buildings as $b)
                            <option value="{{ $b->name }}">{{ $b->name }}</option>
                            @endforeach
                        </select>
                    </div>
                    <div class="col-md-4">
                        <label class="form-label fw-semibold">Photo</label>
                        <input type="file" name="photo" class="form-control" accept="image/*">
                    </div>
                </div>
                <button class="btn btn-primary mt-3 btn-sm"><i class="bi bi-plus-circle me-1"></i>Add</button>
            </form>
        </div>
    </div>
    <div class="table-responsive">
        <table class="table table-bordered table-hover align-middle">
            <thead>
                <tr><th>Photo</th><th>Name</th><th>Position</th><th>Specialization</th><th>Building</th><th>Actions</th></tr>
            </thead>
            <tbody>
            @foreach($doctors as $doc)
            <tr>
                <td>
                    @if($doc->photo)
                    <img src="{{ Storage::url($doc->photo) }}" class="thumb">
                    @else
                    <span class="text-muted small">No photo</span>
                    @endif
                </td>
                <form method="POST" action="{{ route('admin.doctors.update', $doc) }}" enctype="multipart/form-data" id="doc-form-{{ $doc->id }}">
                    @csrf @method('PUT')
                    <td><input type="text" name="name" class="form-control form-control-sm" value="{{ $doc->name }}" required></td>
                    <td><input type="text" name="position" class="form-control form-control-sm" value="{{ $doc->position }}" required></td>
                    <td><input type="text" name="specialization" class="form-control form-control-sm" value="{{ $doc->specialization }}"></td>
                    <td>
                        <select name="building" class="form-select form-select-sm">
                            <option value="">-- None --</option>
                            @foreach($buildings as $b)
                            <option value="{{ $b->name }}" {{ $doc->building === $b->name ? 'selected' : '' }}>{{ $b->name }}</option>
                            @endforeach
                        </select>
                    </td>
                    <td>
                        <input type="file" name="photo" class="form-control form-control-sm mb-1" accept="image/*">
                        <button class="btn btn-primary btn-sm" form="doc-form-{{ $doc->id }}"><i class="bi bi-save"></i></button>
                    </td>
                </form>
                <td>
                    <form method="POST" action="{{ route('admin.doctors.destroy', $doc) }}">
                        @csrf @method('DELETE')
                        <button class="btn btn-danger btn-sm" onclick="return confirm('Delete?')"><i class="bi bi-trash"></i></button>
                    </form>
                </td>
            </tr>
            @endforeach
            </tbody>
        </table>
    </div>
</div>

{{-- EQUIPMENT --}}
<div class="section-panel" id="panel-equipment">
    <h4 class="mb-4"><i class="bi bi-tools me-2 text-success"></i>Medical Equipment</h4>
    <div class="card mb-4">
        <div class="card-header">Add Equipment</div>
        <div class="card-body">
            <form method="POST" action="{{ route('admin.equipment.store') }}" enctype="multipart/form-data">
                @csrf
                <div class="row g-2">
                    <div class="col-md-3">
                        <label class="form-label fw-semibold">Name *</label>
                        <input type="text" name="name" class="form-control" required>
                    </div>
                    <div class="col-md-4">
                        <label class="form-label fw-semibold">Description</label>
                        <input type="text" name="description" class="form-control">
                    </div>
                    <div class="col-md-3">
                        <label class="form-label fw-semibold">Location</label>
                        <input type="text" name="location" class="form-control">
                    </div>
                    <div class="col-md-4">
                        <label class="form-label fw-semibold">Photo</label>
                        <input type="file" name="photo" class="form-control" accept="image/*">
                    </div>
                </div>
                <button class="btn btn-primary mt-3 btn-sm"><i class="bi bi-plus-circle me-1"></i>Add</button>
            </form>
        </div>
    </div>
    <div class="table-responsive">
        <table class="table table-bordered align-middle">
            <thead><tr><th>Photo</th><th>Name</th><th>Description</th><th>Location</th><th>Actions</th></tr></thead>
            <tbody>
            @foreach($equipment as $eq)
            <tr>
                <td>@if($eq->photo)<img src="{{ Storage::url($eq->photo) }}" class="thumb">@else<span class="text-muted small">–</span>@endif</td>
                <form method="POST" action="{{ route('admin.equipment.update', $eq) }}" enctype="multipart/form-data" id="eq-form-{{ $eq->id }}">
                    @csrf @method('PUT')
                    <td><input type="text" name="name" class="form-control form-control-sm" value="{{ $eq->name }}" required></td>
                    <td><input type="text" name="description" class="form-control form-control-sm" value="{{ $eq->description }}"></td>
                    <td><input type="text" name="location" class="form-control form-control-sm" value="{{ $eq->location }}"></td>
                    <td>
                        <input type="file" name="photo" class="form-control form-control-sm mb-1" accept="image/*">
                        <button class="btn btn-primary btn-sm" form="eq-form-{{ $eq->id }}"><i class="bi bi-save"></i></button>
                    </td>
                </form>
                <td>
                    <form method="POST" action="{{ route('admin.equipment.destroy', $eq) }}">
                        @csrf @method('DELETE')
                        <button class="btn btn-danger btn-sm" onclick="return confirm('Delete?')"><i class="bi bi-trash"></i></button>
                    </form>
                </td>
            </tr>
            @endforeach
            </tbody>
        </table>
    </div>
</div>

{{-- ROOMS --}}
<div class="section-panel" id="panel-rooms">
    <h4 class="mb-4"><i class="bi bi-door-open me-2 text-success"></i>Rooms</h4>
    <div class="card mb-4">
        <div class="card-header">Add Room</div>
        <div class="card-body">
            <form method="POST" action="{{ route('admin.rooms.store') }}" enctype="multipart/form-data">
                @csrf
                <div class="row g-2">
                    <div class="col-md-3">
                        <label class="form-label fw-semibold">Name *</label>
                        <input type="text" name="name" class="form-control" required>
                    </div>
                    <div class="col-md-2">
                        <label class="form-label fw-semibold">Type *</label>
                        <input type="text" name="type" class="form-control" placeholder="e.g. Private" required>
                    </div>
                    <div class="col-md-3">
                        <label class="form-label fw-semibold">Building</label>
                        <select name="building" class="form-select">
                            <option value="">-- None --</option>
                            @foreach($buildings as $b)<option value="{{ $b->name }}">{{ $b->name }}</option>@endforeach
                        </select>
                    </div>
                    <div class="col-md-2">
                        <label class="form-label fw-semibold">Floor</label>
                        <input type="text" name="floor" class="form-control" placeholder="e.g. 2nd Floor">
                    </div>
                    <div class="col-12">
                        <label class="form-label fw-semibold">Description</label>
                        <textarea name="description" class="form-control" rows="2"></textarea>
                    </div>
                    <div class="col-md-4">
                        <label class="form-label fw-semibold">Main Photo</label>
                        <input type="file" name="photo" class="form-control" accept="image/*">
                    </div>
                    <div class="col-md-4">
                        <label class="form-label fw-semibold">Additional Photos</label>
                        <input type="file" name="additional_photos[]" class="form-control" accept="image/*" multiple>
                    </div>
                </div>
                <button class="btn btn-primary mt-3 btn-sm"><i class="bi bi-plus-circle me-1"></i>Add Room</button>
            </form>
        </div>
    </div>
    <div class="row g-3">
        @foreach($rooms as $room)
        <div class="col-md-6">
            <div class="card h-100">
                @if($room->photo)<img src="{{ Storage::url($room->photo) }}" class="card-img-top" style="height:140px;object-fit:cover;">@endif
                <div class="card-body">
                    <form method="POST" action="{{ route('admin.rooms.update', $room) }}" enctype="multipart/form-data">
                        @csrf @method('PUT')
                        <div class="row g-1 mb-2">
                            <div class="col-6"><input type="text" name="name" class="form-control form-control-sm" value="{{ $room->name }}" required placeholder="Room name"></div>
                            <div class="col-6"><input type="text" name="type" class="form-control form-control-sm" value="{{ $room->type }}" required placeholder="Type"></div>
                            <div class="col-6">
                                <select name="building" class="form-select form-select-sm">
                                    <option value="">-- Building --</option>
                                    @foreach($buildings as $b)<option value="{{ $b->name }}" {{ $room->building===$b->name?'selected':'' }}>{{ $b->name }}</option>@endforeach
                                </select>
                            </div>
                            <div class="col-6"><input type="text" name="floor" class="form-control form-control-sm" value="{{ $room->floor }}" placeholder="Floor"></div>
                            <div class="col-12"><textarea name="description" class="form-control form-control-sm" rows="2" placeholder="Description">{{ $room->description }}</textarea></div>
                            <div class="col-6">
                                <label class="form-label small">Replace Photo</label>
                                <input type="file" name="photo" class="form-control form-control-sm" accept="image/*">
                            </div>
                            <div class="col-6">
                                <label class="form-label small">More Photos</label>
                                <input type="file" name="additional_photos[]" class="form-control form-control-sm" accept="image/*" multiple>
                            </div>
                        </div>
                        <button class="btn btn-primary btn-sm"><i class="bi bi-save me-1"></i>Update</button>
                    </form>
                    <form method="POST" action="{{ route('admin.rooms.destroy', $room) }}" class="mt-2">
                        @csrf @method('DELETE')
                        <button class="btn btn-danger btn-sm" onclick="return confirm('Delete?')"><i class="bi bi-trash me-1"></i>Delete</button>
                    </form>
                </div>
            </div>
        </div>
        @endforeach
    </div>
</div>

{{-- DIRECTORY --}}
<div class="section-panel" id="panel-directory">
    <h4 class="mb-4"><i class="bi bi-map me-2 text-success"></i>Building Directory</h4>
    <div class="card mb-4">
        <div class="card-header">Add Directory Entry</div>
        <div class="card-body">
            <form method="POST" action="{{ route('admin.directory.store') }}">
                @csrf
                <div class="row g-2">
                    <div class="col-md-3">
                        <label class="form-label fw-semibold">Department *</label>
                        <input type="text" name="department" class="form-control" required>
                    </div>
                    <div class="col-md-3">
                        <label class="form-label fw-semibold">Building</label>
                        <select name="building" class="form-select">
                            <option value="">-- None --</option>
                            @foreach($buildings as $b)<option value="{{ $b->name }}">{{ $b->name }}</option>@endforeach
                        </select>
                    </div>
                    <div class="col-md-2">
                        <label class="form-label fw-semibold">Floor</label>
                        <input type="text" name="floor" class="form-control">
                    </div>
                    <div class="col-md-2">
                        <label class="form-label fw-semibold">Room #</label>
                        <input type="text" name="room_number" class="form-control">
                    </div>
                    <div class="col-md-2">
                        <label class="form-label fw-semibold">Nurse Station</label>
                        <input type="text" name="nurse_station" class="form-control">
                    </div>
                </div>
                <button class="btn btn-primary mt-3 btn-sm"><i class="bi bi-plus-circle me-1"></i>Add Entry</button>
            </form>
        </div>
    </div>
    <div class="table-responsive">
        <table class="table table-bordered align-middle">
            <thead><tr><th>Department</th><th>Building</th><th>Floor</th><th>Room #</th><th>Nurse Station</th><th>Actions</th></tr></thead>
            <tbody>
            @foreach($directory as $dir)
            <tr>
                <form method="POST" action="{{ route('admin.directory.update', $dir) }}" id="dir-form-{{ $dir->id }}">
                    @csrf @method('PUT')
                    <td><input type="text" name="department" class="form-control form-control-sm" value="{{ $dir->department }}" required></td>
                    <td>
                        <select name="building" class="form-select form-select-sm">
                            <option value="">--</option>
                            @foreach($buildings as $b)<option value="{{ $b->name }}" {{ $dir->building===$b->name?'selected':'' }}>{{ $b->name }}</option>@endforeach
                        </select>
                    </td>
                    <td><input type="text" name="floor" class="form-control form-control-sm" value="{{ $dir->floor }}"></td>
                    <td><input type="text" name="room_number" class="form-control form-control-sm" value="{{ $dir->room_number }}"></td>
                    <td><input type="text" name="nurse_station" class="form-control form-control-sm" value="{{ $dir->nurse_station }}"></td>
                    <td>
                        <button class="btn btn-primary btn-sm" form="dir-form-{{ $dir->id }}"><i class="bi bi-save"></i></button>
                    </td>
                </form>
                <td>
                    <form method="POST" action="{{ route('admin.directory.destroy', $dir) }}">
                        @csrf @method('DELETE')
                        <button class="btn btn-danger btn-sm" onclick="return confirm('Delete?')"><i class="bi bi-trash"></i></button>
                    </form>
                </td>
            </tr>
            @endforeach
            </tbody>
        </table>
    </div>
</div>

{{-- HISTORY --}}
<div class="section-panel" id="panel-history">
    <h4 class="mb-4"><i class="bi bi-clock-history me-2 text-success"></i>Hospital History Timeline</h4>
    <div class="card mb-4">
        <div class="card-header">Add History Entry</div>
        <div class="card-body">
            <form method="POST" action="{{ route('admin.history.store') }}" enctype="multipart/form-data">
                @csrf
                <div class="row g-2">
                    <div class="col-md-2">
                        <label class="form-label fw-semibold">Year *</label>
                        <input type="text" name="year" class="form-control" placeholder="1976" required>
                    </div>
                    <div class="col-md-4">
                        <label class="form-label fw-semibold">Title *</label>
                        <input type="text" name="title" class="form-control" required>
                    </div>
                    <div class="col-md-6">
                        <label class="form-label fw-semibold">Content *</label>
                        <textarea name="content" class="form-control" rows="2" required></textarea>
                    </div>
                    <div class="col-md-4">
                        <label class="form-label fw-semibold">Photo</label>
                        <input type="file" name="photo" class="form-control" accept="image/*">
                    </div>
                </div>
                <button class="btn btn-primary mt-3 btn-sm"><i class="bi bi-plus-circle me-1"></i>Add Entry</button>
            </form>
        </div>
    </div>
    @foreach($historyEntries as $entry)
    <div class="card mb-3">
        <div class="card-body">
            <form method="POST" action="{{ route('admin.history.update', $entry) }}" enctype="multipart/form-data">
                @csrf @method('PUT')
                <div class="row g-2 align-items-start">
                    @if($entry->photo)<div class="col-auto"><img src="{{ Storage::url($entry->photo) }}" class="thumb"></div>@endif
                    <div class="col-md-1"><input type="text" name="year" class="form-control form-control-sm" value="{{ $entry->year }}" required></div>
                    <div class="col-md-3"><input type="text" name="title" class="form-control form-control-sm" value="{{ $entry->title }}" required></div>
                    <div class="col-md-5"><textarea name="content" class="form-control form-control-sm" rows="2" required>{{ $entry->content }}</textarea></div>
                    <div class="col-md-3">
                        <label class="form-label small">Replace Photo</label>
                        <input type="file" name="photo" class="form-control form-control-sm" accept="image/*">
                    </div>
                    <div class="col-12">
                        <button class="btn btn-primary btn-sm"><i class="bi bi-save me-1"></i>Update</button>
                    </div>
                </div>
            </form>
            <form method="POST" action="{{ route('admin.history.destroy', $entry) }}" class="mt-2">
                @csrf @method('DELETE')
                <button class="btn btn-danger btn-sm" onclick="return confirm('Delete?')"><i class="bi bi-trash me-1"></i>Delete</button>
            </form>
        </div>
    </div>
    @endforeach
</div>

{{-- FOUNDER --}}
<div class="section-panel" id="panel-founder">
    <h4 class="mb-4"><i class="bi bi-person-badge me-2 text-success"></i>Founder</h4>
    <div class="card mb-4">
        <div class="card-header">Add Founder</div>
        <div class="card-body">
            <form method="POST" action="{{ route('admin.founder.store') }}" enctype="multipart/form-data">
                @csrf
                <div class="row g-2">
                    <div class="col-md-4">
                        <label class="form-label fw-semibold">Name *</label>
                        <input type="text" name="name" class="form-control" required>
                    </div>
                    <div class="col-md-4">
                        <label class="form-label fw-semibold">Title</label>
                        <input type="text" name="title" class="form-control">
                    </div>
                    <div class="col-12">
                        <label class="form-label fw-semibold">Bio</label>
                        <textarea name="bio" class="form-control" rows="3"></textarea>
                    </div>
                    <div class="col-md-4">
                        <label class="form-label fw-semibold">Photo</label>
                        <input type="file" name="photo" class="form-control" accept="image/*">
                    </div>
                </div>
                <button class="btn btn-primary mt-3 btn-sm"><i class="bi bi-plus-circle me-1"></i>Add Founder</button>
            </form>
        </div>
    </div>
    @foreach($founders as $founder)
    <div class="card mb-3">
        <div class="card-body">
            <form method="POST" action="{{ route('admin.founder.update', $founder) }}" enctype="multipart/form-data">
                @csrf @method('PUT')
                <div class="row g-2 align-items-start">
                    @if($founder->photo)<div class="col-auto"><img src="{{ Storage::url($founder->photo) }}" class="thumb rounded-circle"></div>@endif
                    <div class="col-md-3"><input type="text" name="name" class="form-control form-control-sm" value="{{ $founder->name }}" required></div>
                    <div class="col-md-3"><input type="text" name="title" class="form-control form-control-sm" value="{{ $founder->title }}"></div>
                    <div class="col-12"><textarea name="bio" class="form-control form-control-sm" rows="3">{{ $founder->bio }}</textarea></div>
                    <div class="col-md-4">
                        <label class="form-label small">Replace Photo</label>
                        <input type="file" name="photo" class="form-control form-control-sm" accept="image/*">
                    </div>
                    <div class="col-12">
                        <button class="btn btn-primary btn-sm"><i class="bi bi-save me-1"></i>Update</button>
                    </div>
                </div>
            </form>
            <form method="POST" action="{{ route('admin.founder.destroy', $founder) }}" class="mt-2">
                @csrf @method('DELETE')
                <button class="btn btn-danger btn-sm" onclick="return confirm('Delete?')"><i class="bi bi-trash me-1"></i>Delete</button>
            </form>
        </div>
    </div>
    @endforeach
</div>

{{-- NEWS --}}
<div class="section-panel" id="panel-news">
    <h4 class="mb-4"><i class="bi bi-newspaper me-2 text-success"></i>News & Job Openings</h4>
    <div class="card mb-4">
        <div class="card-header">Add News / Job Opening</div>
        <div class="card-body">
            <form method="POST" action="{{ route('admin.news.store') }}" enctype="multipart/form-data">
                @csrf
                <div class="row g-2">
                    <div class="col-md-5">
                        <label class="form-label fw-semibold">Title *</label>
                        <input type="text" name="title" class="form-control" required>
                    </div>
                    <div class="col-md-2">
                        <label class="form-label fw-semibold">Type *</label>
                        <select name="type" class="form-select">
                            <option value="general">General</option>
                            <option value="job">Job Opening</option>
                        </select>
                    </div>
                    <div class="col-md-3">
                        <label class="form-label fw-semibold">Date *</label>
                        <input type="date" name="date" class="form-control" required value="{{ date('Y-m-d') }}">
                    </div>
                    <div class="col-12">
                        <label class="form-label fw-semibold">Content *</label>
                        <textarea name="content" class="form-control" rows="3" required></textarea>
                    </div>
                    <div class="col-md-4">
                        <label class="form-label fw-semibold">Photo</label>
                        <input type="file" name="photo" class="form-control" accept="image/*">
                    </div>
                </div>
                <button class="btn btn-primary mt-3 btn-sm"><i class="bi bi-plus-circle me-1"></i>Add</button>
            </form>
        </div>
    </div>
    @foreach($news as $item)
    <div class="card mb-3">
        <div class="card-body">
            <form method="POST" action="{{ route('admin.news.update', $item) }}" enctype="multipart/form-data">
                @csrf @method('PUT')
                <div class="row g-2 align-items-start">
                    @if($item->photo)<div class="col-auto"><img src="{{ Storage::url($item->photo) }}" class="thumb"></div>@endif
                    <div class="col-md-4"><input type="text" name="title" class="form-control form-control-sm" value="{{ $item->title }}" required></div>
                    <div class="col-md-2">
                        <select name="type" class="form-select form-select-sm">
                            <option value="general" {{ $item->type==='general'?'selected':'' }}>General</option>
                            <option value="job" {{ $item->type==='job'?'selected':'' }}>Job Opening</option>
                        </select>
                    </div>
                    <div class="col-md-2"><input type="date" name="date" class="form-control form-control-sm" value="{{ $item->date }}" required></div>
                    <div class="col-12"><textarea name="content" class="form-control form-control-sm" rows="2" required>{{ $item->content }}</textarea></div>
                    <div class="col-md-4">
                        <label class="form-label small">Replace Photo</label>
                        <input type="file" name="photo" class="form-control form-control-sm" accept="image/*">
                    </div>
                    <div class="col-12">
                        <button class="btn btn-primary btn-sm"><i class="bi bi-save me-1"></i>Update</button>
                    </div>
                </div>
            </form>
            <form method="POST" action="{{ route('admin.news.destroy', $item) }}" class="mt-2">
                @csrf @method('DELETE')
                <button class="btn btn-danger btn-sm" onclick="return confirm('Delete?')"><i class="bi bi-trash me-1"></i>Delete</button>
            </form>
        </div>
    </div>
    @endforeach
</div>

{{-- ANNOUNCEMENTS --}}
<div class="section-panel" id="panel-announcements">
    <h4 class="mb-4"><i class="bi bi-megaphone me-2 text-success"></i>Announcements & Events</h4>
    <div class="card mb-4">
        <div class="card-header">Add Announcement</div>
        <div class="card-body">
            <form method="POST" action="{{ route('admin.announcements.store') }}" enctype="multipart/form-data">
                @csrf
                <div class="row g-2">
                    <div class="col-md-5">
                        <label class="form-label fw-semibold">Title *</label>
                        <input type="text" name="title" class="form-control" required>
                    </div>
                    <div class="col-md-2">
                        <label class="form-label fw-semibold">Category *</label>
                        <select name="category" class="form-select">
                            <option value="general">General</option>
                            <option value="event">Event</option>
                            <option value="promo">Promo</option>
                        </select>
                    </div>
                    <div class="col-md-3">
                        <label class="form-label fw-semibold">Date *</label>
                        <input type="date" name="date" class="form-control" required value="{{ date('Y-m-d') }}">
                    </div>
                    <div class="col-12">
                        <label class="form-label fw-semibold">Content *</label>
                        <textarea name="content" class="form-control" rows="3" required></textarea>
                    </div>
                    <div class="col-md-4">
                        <label class="form-label fw-semibold">Photo</label>
                        <input type="file" name="photo" class="form-control" accept="image/*">
                    </div>
                </div>
                <button class="btn btn-primary mt-3 btn-sm"><i class="bi bi-plus-circle me-1"></i>Add</button>
            </form>
        </div>
    </div>
    @foreach($announcements as $item)
    <div class="card mb-3">
        <div class="card-body">
            <form method="POST" action="{{ route('admin.announcements.update', $item) }}" enctype="multipart/form-data">
                @csrf @method('PUT')
                <div class="row g-2 align-items-start">
                    @if($item->photo)<div class="col-auto"><img src="{{ Storage::url($item->photo) }}" class="thumb"></div>@endif
                    <div class="col-md-4"><input type="text" name="title" class="form-control form-control-sm" value="{{ $item->title }}" required></div>
                    <div class="col-md-2">
                        <select name="category" class="form-select form-select-sm">
                            <option value="general" {{ $item->category==='general'?'selected':'' }}>General</option>
                            <option value="event" {{ $item->category==='event'?'selected':'' }}>Event</option>
                            <option value="promo" {{ $item->category==='promo'?'selected':'' }}>Promo</option>
                        </select>
                    </div>
                    <div class="col-md-2"><input type="date" name="date" class="form-control form-control-sm" value="{{ $item->date }}" required></div>
                    <div class="col-12"><textarea name="content" class="form-control form-control-sm" rows="2" required>{{ $item->content }}</textarea></div>
                    <div class="col-md-4">
                        <label class="form-label small">Replace Photo</label>
                        <input type="file" name="photo" class="form-control form-control-sm" accept="image/*">
                    </div>
                    <div class="col-12">
                        <button class="btn btn-primary btn-sm"><i class="bi bi-save me-1"></i>Update</button>
                    </div>
                </div>
            </form>
            <form method="POST" action="{{ route('admin.announcements.destroy', $item) }}" class="mt-2">
                @csrf @method('DELETE')
                <button class="btn btn-danger btn-sm" onclick="return confirm('Delete?')"><i class="bi bi-trash me-1"></i>Delete</button>
            </form>
        </div>
    </div>
    @endforeach
</div>

{{-- HMO --}}
<div class="section-panel" id="panel-hmo">
    <h4 class="mb-4"><i class="bi bi-shield-check me-2 text-success"></i>PhilHealth & HMO</h4>

    <div class="card mb-4">
        <div class="card-header">Add HMO / Insurance</div>
        <div class="card-body">
            <form method="POST" action="{{ route('admin.hmo.store') }}">
                @csrf
                <div class="row g-2">
                    <div class="col-md-4">
                        <label class="form-label fw-semibold">Name *</label>
                        <input type="text" name="name" class="form-control" placeholder="e.g. Maxicare" required>
                    </div>
                    <div class="col-md-4">
                        <label class="form-label fw-semibold">Type</label>
                        <input type="text" name="type" class="form-control" placeholder="e.g. HMO, Insurance">
                    </div>
                </div>
                <button class="btn btn-primary mt-3 btn-sm"><i class="bi bi-plus-circle me-1"></i>Add</button>
            </form>
        </div>
    </div>

    <div class="table-responsive">
        <table class="table table-bordered align-middle">
            <thead><tr><th>Name</th><th>Type</th><th>Actions</th></tr></thead>
            <tbody>
            @foreach($hmos as $hmo)
            <tr>
                <form method="POST" action="{{ route('admin.hmo.update', $hmo) }}" id="hmo-form-{{ $hmo->id }}">
                    @csrf @method('PUT')
                    <td><input type="text" name="name" class="form-control form-control-sm" value="{{ $hmo->name }}" required></td>
                    <td><input type="text" name="type" class="form-control form-control-sm" value="{{ $hmo->type }}"></td>
                    <td>
                        <button class="btn btn-primary btn-sm" form="hmo-form-{{ $hmo->id }}"><i class="bi bi-save"></i></button>
                    </td>
                </form>
                <td>
                    <form method="POST" action="{{ route('admin.hmo.destroy', $hmo) }}">
                        @csrf @method('DELETE')
                        <button class="btn btn-danger btn-sm" onclick="return confirm('Delete?')"><i class="bi bi-trash"></i></button>
                    </form>
                </td>
            </tr>
            @endforeach
            </tbody>
        </table>
    </div>
</div>
{{-- SETTINGS --}}
<div class="section-panel" id="panel-settings">
    <h4 class="mb-4"><i class="bi bi-gear me-2 text-success"></i>Site Settings</h4>

    <div class="card mb-4">
        <div class="card-header">Hero Cover Photo</div>
        <div class="card-body">
            @if($heroCoverPhoto)
            <div class="mb-3">
                <p class="fw-semibold small mb-2">Current Cover Photo:</p>
                <img src="{{ Storage::url($heroCoverPhoto) }}"
                     class="img-fluid rounded-3 mb-3"
                     style="max-height:200px;object-fit:cover;width:100%;">
            </div>
            @endif
            <form method="POST" action="{{ route('admin.settings.update') }}" enctype="multipart/form-data">
                @csrf
                <div class="mb-3">
                    <label class="form-label fw-semibold">Upload New Cover Photo</label>
                    <input type="file" name="hero_cover_photo" class="form-control" accept="image/*">
                    <div class="form-text">Recommended size: 1920x600px or wider</div>
                </div>
                <div class="d-flex gap-2">
                    <button class="btn btn-primary btn-sm"><i class="bi bi-upload me-1"></i>Upload Photo</button>
                </div>
            </form>
            @if($heroCoverPhoto)
            <form method="POST" action="{{ route('admin.settings.update') }}" class="mt-2">
                @csrf
                <input type="hidden" name="remove_hero_cover" value="1">
                <button class="btn btn-danger btn-sm" onclick="return confirm('Remove cover photo?')">
                    <i class="bi bi-trash me-1"></i>Remove Cover Photo
                </button>
            </form>
            @endif
        </div>
    </div>
</div>
@endsection