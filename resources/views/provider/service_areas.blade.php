@extends('layouts.main')

@section('content')
<div class="container mx-auto p-4 sm:p-6 lg:p-8">
    <div class="max-w-3xl mx-auto bg-white shadow-lg rounded-lg overflow-hidden">
        <div class="p-6">
            <h1 class="text-3xl font-bold text-gray-900 mb-6">Manage Service Areas</h1>
            <p class="text-gray-600 mb-8">Define the geographical areas where you offer your services. You can add multiple areas, specify a service radius, and add travel notes.</p>

            <div id="alert-container"></div>

            <form id="service-area-form" class="space-y-6">
                @csrf
                <div class="flex flex-col sm:flex-row gap-4">
                    <div class="flex-grow">
                        <label for="area_name" class="block text-sm font-medium text-gray-700">Area Name</label>
                        <input type="text" name="area_name" id="area_name" class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-blue-500 focus:ring-blue-500 sm:text-sm p-2" placeholder="e.g., DHA Phase 5, Gulberg">
                        <p class="mt-1 text-sm text-red-600 hidden" id="area_name_error"></p>
                    </div>
                    <div class="w-full sm:w-32">
                        <label for="service_radius" class="block text-sm font-medium text-gray-700">Radius (KM)</label>
                        <input type="number" name="service_radius" id="service_radius" class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-blue-500 focus:ring-blue-500 sm:text-sm p-2" placeholder="e.g., 5">
                        <p class="mt-1 text-sm text-red-600 hidden" id="service_radius_error"></p>
                    </div>
                </div>
                <div>
                    <label for="travel_notes" class="block text-sm font-medium text-gray-700">Travel Notes (Optional)</label>
                    <textarea name="travel_notes" id="travel_notes" rows="2" class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-blue-500 focus:ring-blue-500 sm:text-sm p-2" placeholder="e.g., Extra charges for areas beyond 10km"></textarea>
                    <p class="mt-1 text-sm text-red-600 hidden" id="travel_notes_error"></p>
                </div>
                <button type="submit" class="inline-flex items-center px-4 py-2 border border-transparent text-sm font-medium rounded-md shadow-sm text-white bg-blue-600 hover:bg-blue-700 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-blue-500">
                    Add Service Area
                </button>
            </form>

            <div class="mt-8">
                <h2 class="text-2xl font-bold text-gray-800 mb-4">Your Service Areas</h2>
                <div id="service-areas-list" class="space-y-4">
                    @forelse($serviceAreas as $area)
                        <div class="flex items-center justify-between bg-gray-50 p-4 rounded-md shadow-sm" data-id="{{ $area->id }}">
                            <div>
                                <p class="text-lg font-semibold text-gray-800">{{ $area->area_name }}</p>
                                @if($area->service_radius)
                                    <p class="text-sm text-gray-600">Radius: {{ $area->service_radius }} KM</p>
                                @endif
                                @if($area->travel_notes)
                                    <p class="text-sm text-gray-600">Notes: {{ $area->travel_notes }}</p>
                                @endif
                            </div>
                            <div>
                                <button type="button" class="edit-area-btn text-blue-600 hover:text-blue-900 mr-3" data-id="{{ $area->id }}" data-name="{{ $area->area_name }}" data-radius="{{ $area->service_radius }}" data-notes="{{ $area->travel_notes }}">Edit</button>
                                <button type="button" class="delete-area-btn text-red-600 hover:text-red-900" data-id="{{ $area->id }}">Delete</button>
                            </div>
                        </div>
                    @empty
                        <p class="text-gray-600" id="no-areas-message">No service areas added yet.</p>
                    @endforelse
                </div>
            </div>
        </div>
    </div>
</div>

<script>
    document.addEventListener('DOMContentLoaded', function() {
        const form = document.getElementById('service-area-form');
        const areaNameInput = document.getElementById('area_name');
        const serviceRadiusInput = document.getElementById('service_radius');
        const travelNotesInput = document.getElementById('travel_notes');
        const serviceAreasList = document.getElementById('service-areas-list');
        const noAreasMessage = document.getElementById('no-areas-message');
        const alertContainer = document.getElementById('alert-container');

        let editingAreaId = null;

        function showAlert(message, type = 'success') {
            const alertDiv = document.createElement('div');
            alertDiv.className = `p-4 mb-4 text-sm rounded-lg ${type === 'success' ? 'bg-green-100 text-green-800' : 'bg-red-100 text-red-800'}`;
            alertDiv.innerHTML = message;
            alertContainer.innerHTML = ''; // Clear previous alerts
            alertContainer.appendChild(alertDiv);
            setTimeout(() => alertDiv.remove(), 5000); // Remove after 5 seconds
        }

        function clearErrors() {
            document.querySelectorAll('.text-red-600').forEach(el => {
                el.classList.add('hidden');
                el.textContent = '';
            });
        }

        function displayErrors(errors) {
            clearErrors();
            for (const field in errors) {
                const errorElement = document.getElementById(`${field}_error`);
                if (errorElement) {
                    errorElement.textContent = errors[field][0];
                    errorElement.classList.remove('hidden');
                }
            }
        }

        function addServiceAreaToDOM(area) {
            const areaDiv = document.createElement('div');
            areaDiv.className = 'flex items-center justify-between bg-gray-50 p-4 rounded-md shadow-sm';
            areaDiv.dataset.id = area.id;
            areaDiv.innerHTML = `
                <div>
                    <p class="text-lg font-semibold text-gray-800">${area.area_name}</p>
                    ${area.service_radius ? `<p class="text-sm text-gray-600">Radius: ${area.service_radius} KM</p>` : ''}
                    ${area.travel_notes ? `<p class="text-sm text-gray-600">Notes: ${area.travel_notes}</p>` : ''}
                </div>
                <div>
                    <button type="button" class="edit-area-btn text-blue-600 hover:text-blue-900 mr-3" 
                            data-id="${area.id}" data-name="${area.area_name}" 
                            data-radius="${area.service_radius || ''}" data-notes="${area.travel_notes || ''}">Edit</button>
                    <button type="button" class="delete-area-btn text-red-600 hover:text-red-900" data-id="${area.id}">Delete</button>
                </div>
            `;
            serviceAreasList.appendChild(areaDiv);
            if (noAreasMessage) noAreasMessage.classList.add('hidden');
        }

        function updateServiceAreaInDOM(area) {
            const areaDiv = serviceAreasList.querySelector(`div[data-id="${area.id}"]`);
            if (areaDiv) {
                areaDiv.innerHTML = `
                    <div>
                        <p class="text-lg font-semibold text-gray-800">${area.area_name}</p>
                        ${area.service_radius ? `<p class="text-sm text-gray-600">Radius: ${area.service_radius} KM</p>` : ''}
                        ${area.travel_notes ? `<p class="text-sm text-gray-600">Notes: ${area.travel_notes}</p>` : ''}
                    </div>
                    <div>
                        <button type="button" class="edit-area-btn text-blue-600 hover:text-blue-900 mr-3" 
                                data-id="${area.id}" data-name="${area.area_name}" 
                                data-radius="${area.service_radius || ''}" data-notes="${area.travel_notes || ''}">Edit</button>
                        <button type="button" class="delete-area-btn text-red-600 hover:text-red-900" data-id="${area.id}">Delete</button>
                    </div>
                `;
            }
        }

        form.addEventListener('submit', function(e) {
            e.preventDefault();
            clearErrors();

            const formData = {
                area_name: areaNameInput.value,
                service_radius: serviceRadiusInput.value,
                travel_notes: travelNotesInput.value,
                _token: document.querySelector('input[name="_token"]').value
            };

            let url = '{{ route('provider.service-areas.store') }}';
            let method = 'POST';

            if (editingAreaId) {
                url = `/provider/service-areas/${editingAreaId}`;
                method = 'PUT';
                formData._method = 'PUT'; // For Laravel PUT requests
            }

            fetch(url, {
                method: method,
                headers: {
                    'Content-Type': 'application/json',
                    'Accept': 'application/json',
                    'X-CSRF-TOKEN': formData._token
                },
                body: JSON.stringify(formData)
            })
            .then(response => response.json().then(data => ({status: response.status, body: data})))
            .then(({status, body}) => {
                if (status === 201 || status === 200) {
                    showAlert(body.message, 'success');
                    if (editingAreaId) {
                        updateServiceAreaInDOM(body.serviceArea);
                    } else {
                        addServiceAreaToDOM(body.serviceArea);
                    }
                    form.reset();
                    editingAreaId = null;
                    form.querySelector('button[type="submit"]').textContent = 'Add Service Area';
                } else if (status === 422) {
                    displayErrors(body.errors);
                    showAlert('Please correct the errors in the form.', 'error');
                } else {
                    showAlert(body.message || 'An unexpected error occurred.', 'error');
                }
            })
            .catch(error => {
                console.error('Error:', error);
                showAlert('An error occurred while saving the service area.', 'error');
            });
        });

        serviceAreasList.addEventListener('click', function(e) {
            if (e.target.classList.contains('delete-area-btn')) {
                const areaId = e.target.dataset.id;
                if (confirm('Are you sure you want to delete this service area?')) {
                    fetch(`/provider/service-areas/${areaId}`, {
                        method: 'DELETE',
                        headers: {
                            'X-CSRF-TOKEN': document.querySelector('input[name="_token"]').value,
                            'Accept': 'application/json'
                        }
                    })
                    .then(response => response.json().then(data => ({status: response.status, body: data})))
                    .then(({status, body}) => {
                        if (status === 200) {
                            showAlert(body.message, 'success');
                            e.target.closest('div[data-id]').remove();
                            if (serviceAreasList.children.length === 0) {
                                if (noAreasMessage) noAreasMessage.classList.remove('hidden');
                            }
                        } else {
                            showAlert(body.message || 'An error occurred during deletion.', 'error');
                        }
                    })
                    .catch(error => {
                        console.error('Error:', error);
                        showAlert('An error occurred while deleting the service area.', 'error');
                    });
                }
            } else if (e.target.classList.contains('edit-area-btn')) {
                editingAreaId = e.target.dataset.id;
                areaNameInput.value = e.target.dataset.name;
                serviceRadiusInput.value = e.target.dataset.radius;
                travelNotesInput.value = e.target.dataset.notes;
                form.querySelector('button[type="submit"]').textContent = 'Update Service Area';
                window.scrollTo({ top: 0, behavior: 'smooth' });
            }
        });
    });
</script>
@endsection
