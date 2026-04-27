@extends('layouts.app')

@section('title', 'Master Data - Yields Structure')

@section('content')
<div x-data="yieldsApp()" x-init="init()" class="space-y-6 max-w-7xl mx-auto">
    
    <!-- Header Section -->
    <div class="flex flex-col md:flex-row md:items-center justify-between gap-4 bg-white p-6 rounded-2xl shadow-sm border border-gray-100">
        <div>
            <h1 class="text-2xl font-bold text-gray-900 tracking-tight">Yields Structure</h1>
            <p class="text-sm text-gray-500 mt-1">Manage parent-child breakdown of chicken production</p>
        </div>
        <div class="flex gap-3">
            <button @click="openModal('addMainPart')" class="inline-flex items-center justify-center px-4 py-2 text-sm font-medium text-white bg-blue-600 rounded-lg hover:bg-blue-700 transition-colors shadow-sm shadow-blue-200">
                <svg class="w-4 h-4 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"></path></svg>
                Add Main Part
            </button>
        </div>
    </div>

    <!-- Main Parts Grid -->
    <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-4 xl:gap-6">
        <template x-for="(part, index) in mainParts" :key="index">
            <div 
                @click="selectPart(part)"
                :class="{
                    'ring-2 ring-blue-500 bg-blue-50/50 scale-[1.02]': selectedPart && selectedPart.name === part.name,
                    'hover:shadow-md hover:-translate-y-1 bg-white': !selectedPart || selectedPart.name !== part.name
                }"
                class="relative p-5 rounded-2xl border border-gray-100 shadow-sm transition-all duration-300 cursor-pointer group flex flex-col justify-between h-full"
            >
                <div class="flex justify-between items-start mb-4">
                    <div class="w-10 h-10 rounded-xl flex items-center justify-center bg-gray-50 text-gray-500 group-hover:bg-blue-100 group-hover:text-blue-600 transition-colors">
                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M14 10l-2 1m0 0l-2-1m2 1v2.5M20 7l-2 1m2-1l-2-1m2 1v2.5M14 4l-2-1-2 1M4 7l2-1M4 7l2 1M4 7v2.5M12 21l-2-1m2 1l2-1m-2 1v-2.5M6 18l-2-1v-2.5M18 18l2-1v-2.5"></path></svg>
                    </div>
                    
                    <!-- Action Menu -->
                    <div class="flex gap-1 opacity-0 group-hover:opacity-100 transition-opacity">
                        <button @click.stop="openModal('editPart', part)" class="p-1.5 text-gray-400 hover:text-blue-600 rounded-md hover:bg-blue-50 transition-colors">
                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15.232 5.232l3.536 3.536m-2.036-5.036a2.5 2.5 0 113.536 3.536L6.5 21.036H3v-3.572L16.732 3.732z"></path></svg>
                        </button>
                        <button @click.stop="deletePart(part)" class="p-1.5 text-gray-400 hover:text-red-600 rounded-md hover:bg-red-50 transition-colors">
                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"></path></svg>
                        </button>
                    </div>
                </div>

                <div>
                    <h3 class="text-lg font-semibold text-gray-900 group-hover:text-blue-700 transition-colors" x-text="part.name"></h3>
                    <div class="mt-2 flex items-end gap-2">
                        <span class="text-3xl font-bold text-gray-900" x-text="part.yield"></span>
                        <span class="text-sm font-medium text-gray-500 mb-1">%</span>
                    </div>
                </div>
                
                <div x-show="part.hasProcesses" class="absolute bottom-4 right-4 flex items-center justify-center w-6 h-6 rounded-full bg-blue-100 text-blue-600">
                    <svg class="w-3 h-3" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7"></path></svg>
                </div>
            </div>
        </template>
    </div>

    <!-- Sub-processes breakdown -->
    <div x-show="selectedPart !== null" x-transition:enter="transition ease-out duration-300" x-transition:enter-start="opacity-0 translate-y-4" x-transition:enter-end="opacity-100 translate-y-0" class="mt-8">
        
        <div class="flex items-center justify-between mb-6 border-b border-gray-200 pb-4">
            <div class="flex items-center gap-3">
                <div class="w-2 h-8 bg-blue-500 rounded-full"></div>
                <h2 class="text-xl font-bold text-gray-900">
                    Process Breakdown: <span x-text="selectedPart ? selectedPart.name : ''" class="text-blue-600"></span>
                </h2>
                <span class="bg-gray-100 text-gray-700 text-xs font-semibold px-2.5 py-0.5 rounded-full border border-gray-200 ml-2" x-text="selectedPart ? selectedPart.yield + '%' : ''"></span>
            </div>
            <button @click="openModal('addProcess', selectedPart)" class="inline-flex items-center justify-center px-3 py-1.5 text-sm font-medium text-blue-700 bg-blue-50 border border-blue-200 rounded-lg hover:bg-blue-100 transition-colors">
                <svg class="w-4 h-4 mr-1.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"></path></svg>
                Add Process Group
            </button>
        </div>

        <div class="space-y-6">
            <template x-if="selectedPart && !selectedPart.hasProcesses">
                <div class="bg-gray-50 border border-dashed border-gray-300 rounded-2xl p-12 text-center">
                    <div class="inline-flex items-center justify-center w-12 h-12 rounded-full bg-gray-100 text-gray-400 mb-4">
                        <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M20 7l-8-4-8 4m16 0l-8 4m8-4v10l-8 4m0-10L4 7m8 4v10M4 7v10l8 4"></path></svg>
                    </div>
                    <h3 class="text-lg font-medium text-gray-900 mb-1">No process breakdown</h3>
                    <p class="text-gray-500 max-w-sm mx-auto mb-4">This part does not have any sub-processes defined yet. You can add processes and sub-yields below.</p>
                    <button @click="openModal('addProcess', selectedPart)" class="inline-flex items-center text-sm font-medium text-blue-600 hover:text-blue-700">
                        <svg class="w-4 h-4 mr-1" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"></path></svg>
                        Create first process
                    </button>
                </div>
            </template>

            <template x-if="selectedPart && selectedPart.hasProcesses">
                <div class="grid grid-cols-1 lg:grid-cols-3 gap-6">
                    <template x-for="(process, pIndex) in getProcesses(selectedPart.name)" :key="pIndex">
                        <div class="bg-white rounded-2xl border border-gray-200 shadow-sm overflow-hidden flex flex-col h-full hover:shadow-md transition-shadow">
                            
                            <!-- Process Header -->
                            <div class="bg-gray-50/80 border-b border-gray-100 px-5 py-4 flex justify-between items-center">
                                <div class="flex items-center gap-3">
                                    <span class="flex items-center justify-center w-6 h-6 rounded-md bg-blue-100 text-blue-700 text-xs font-bold" x-text="process.id"></span>
                                    <h3 class="font-semibold text-gray-800" x-text="'Process ' + process.id"></h3>
                                </div>
                                <div class="flex gap-1">
                                    <button @click="openModal('editProcess', process)" class="p-1 text-gray-400 hover:text-blue-600 rounded">
                                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15.232 5.232l3.536 3.536m-2.036-5.036a2.5 2.5 0 113.536 3.536L6.5 21.036H3v-3.572L16.732 3.732z"></path></svg>
                                    </button>
                                    <button @click="deleteProcess(process)" class="p-1 text-gray-400 hover:text-red-600 rounded">
                                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"></path></svg>
                                    </button>
                                </div>
                            </div>
                            
                            <!-- Process Items -->
                            <div class="p-5 flex-1 flex flex-col gap-3">
                                <template x-for="(item, iIndex) in process.items" :key="iIndex">
                                    <div class="group flex items-center justify-between p-3 rounded-xl border border-gray-100 bg-white hover:bg-gray-50 hover:border-gray-200 transition-colors">
                                        <div class="flex items-center gap-3">
                                            <div :class="{
                                                'bg-green-100 text-green-600': item.type === 'main',
                                                'bg-amber-100 text-amber-600': item.type === 'by-product'
                                            }" class="w-2 h-2 rounded-full"></div>
                                            <div>
                                                <div class="text-sm font-medium text-gray-900" x-text="item.name"></div>
                                                <div class="text-xs text-gray-500" x-text="item.type === 'main' ? 'Main Output' : 'By-Product'"></div>
                                            </div>
                                        </div>
                                        <div class="flex items-center gap-3">
                                            <div class="text-right">
                                                <span class="text-base font-bold text-gray-900" x-text="item.yield + '%'"></span>
                                            </div>
                                            <!-- Action buttons for item -->
                                            <div class="flex flex-col gap-1 opacity-0 group-hover:opacity-100 transition-opacity">
                                                <button @click.stop="deleteItem(process, item)" class="text-gray-400 hover:text-red-600">
                                                    <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"></path></svg>
                                                </button>
                                            </div>
                                        </div>
                                    </div>
                                </template>
                            </div>
                            
                            <!-- Add sub-item -->
                            <div class="px-5 pb-5 pt-0 mt-auto">
                                <button @click="openModal('addItem', null, process)" class="w-full py-2 flex items-center justify-center gap-2 text-xs font-medium text-gray-500 hover:text-blue-600 border border-dashed border-gray-300 rounded-lg hover:border-blue-300 hover:bg-blue-50 transition-colors">
                                    <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"></path></svg>
                                    Add Output / By-product
                                </button>
                            </div>

                        </div>
                    </template>
                </div>
            </template>
        </div>
    </div>

    <!-- Modal Form (Placeholder for CRUD) -->
    <div x-show="isModalOpen" class="relative z-50" aria-labelledby="modal-title" role="dialog" aria-modal="true" style="display: none;">
        <div x-show="isModalOpen" x-transition.opacity class="fixed inset-0 bg-gray-900/50 backdrop-blur-sm transition-opacity"></div>
        <div class="fixed inset-0 z-10 w-screen overflow-y-auto">
            <div class="flex min-h-full items-end justify-center p-4 text-center sm:items-center sm:p-0">
                <div x-show="isModalOpen" x-transition:enter="ease-out duration-300" x-transition:enter-start="opacity-0 translate-y-4 sm:translate-y-0 sm:scale-95" x-transition:enter-end="opacity-100 translate-y-0 sm:scale-100" x-transition:leave="ease-in duration-200" x-transition:leave-start="opacity-100 translate-y-0 sm:scale-100" x-transition:leave-end="opacity-0 translate-y-4 sm:translate-y-0 sm:scale-95" @click.away="closeModal()" class="relative transform overflow-hidden rounded-2xl bg-white text-left shadow-xl transition-all sm:my-8 sm:w-full sm:max-w-lg border border-gray-100">
                    <div class="bg-white px-4 pb-4 pt-5 sm:p-6 sm:pb-4">
                        <div class="sm:flex sm:items-start">
                            <div class="mt-3 text-center sm:ml-4 sm:mt-0 sm:text-left w-full">
                                <h3 class="text-xl font-semibold leading-6 text-gray-900 mb-6" id="modal-title" x-text="modalTitle"></h3>
                                <div class="mt-2 space-y-4">
                                    <div>
                                        <label class="block text-sm font-medium leading-6 text-gray-900">Name</label>
                                        <div class="mt-2">
                                            <input type="text" x-model="formData.name" class="block w-full rounded-lg border-0 py-2 px-3 text-gray-900 shadow-sm ring-1 ring-inset ring-gray-300 placeholder:text-gray-400 focus:ring-2 focus:ring-inset focus:ring-blue-600 sm:text-sm sm:leading-6">
                                        </div>
                                    </div>
                                    <div>
                                        <label class="block text-sm font-medium leading-6 text-gray-900">Yield (%)</label>
                                        <div class="mt-2">
                                            <input type="number" step="0.1" x-model="formData.yield" class="block w-full rounded-lg border-0 py-2 px-3 text-gray-900 shadow-sm ring-1 ring-inset ring-gray-300 placeholder:text-gray-400 focus:ring-2 focus:ring-inset focus:ring-blue-600 sm:text-sm sm:leading-6">
                                        </div>
                                    </div>
                                    <div x-show="modalMode === 'addItem'">
                                        <label class="block text-sm font-medium leading-6 text-gray-900">Type</label>
                                        <div class="mt-2">
                                            <select x-model="formData.type" class="block w-full rounded-lg border-0 py-2 px-3 text-gray-900 shadow-sm ring-1 ring-inset ring-gray-300 focus:ring-2 focus:ring-inset focus:ring-blue-600 sm:text-sm sm:leading-6">
                                                <option value="main">Main Output</option>
                                                <option value="by-product">By-Product</option>
                                            </select>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="bg-gray-50 px-4 py-4 sm:flex sm:flex-row-reverse sm:px-6 border-t border-gray-100">
                        <button type="button" @click="saveModal()" class="inline-flex w-full justify-center rounded-lg bg-blue-600 px-4 py-2 text-sm font-semibold text-white shadow-sm hover:bg-blue-500 sm:ml-3 sm:w-auto transition-colors">Save</button>
                        <button type="button" @click="closeModal()" class="mt-3 inline-flex w-full justify-center rounded-lg bg-white px-4 py-2 text-sm font-semibold text-gray-900 shadow-sm ring-1 ring-inset ring-gray-300 hover:bg-gray-50 sm:mt-0 sm:w-auto transition-colors">Cancel</button>
                    </div>
                </div>
            </div>
        </div>
    </div>

</div>

<script>
document.addEventListener('alpine:init', () => {
    Alpine.data('yieldsApp', () => ({
        mainParts: @json($mainParts),
        
        processesData: @json($processesData),

        selectedPart: null,
        
        isModalOpen: false,
        modalMode: '', // addMainPart, editPart, addProcess, editProcess, addItem
        modalTitle: '',
        formData: {
            name: '',
            yield: 0,
            type: 'main'
        },
        editingData: null,
        editingProcess: null,
        csrfToken: '{{ csrf_token() }}',

        init() {
            // Auto-select สันในไก่ for demonstration if desired
            // this.selectedPart = this.mainParts.find(p => p.name === 'สันในไก่');
        },

        selectPart(part) {
            if(this.selectedPart && this.selectedPart.name === part.name) {
                this.selectedPart = null; // toggle off
            } else {
                this.selectedPart = part;
            }
        },

        getProcesses(partName) {
            return this.processesData[partName] || [];
        },

        openModal(mode, data = null, process = null) {
            this.modalMode = mode;
            this.isModalOpen = true;
            this.editingData = data;
            this.editingProcess = process;
            
            if (mode === 'addMainPart') {
                this.modalTitle = 'Add Main Part';
                this.formData = { name: '', yield: 0, type: 'main' };
            } else if (mode === 'editPart') {
                this.modalTitle = 'Edit Part: ' + data.name;
                this.formData = { name: data.name, yield: data.yield, type: 'main' };
            } else if (mode === 'addProcess') {
                this.modalTitle = 'Add First Output for Process';
                this.formData = { name: '', yield: 0, type: 'main' };
            } else if (mode === 'addItem') {
                this.modalTitle = 'Add Output to Process ' + (process.process_number || process.id);
                this.formData = { name: '', yield: 0, type: 'by-product' };
            }
        },

        closeModal() {
            this.isModalOpen = false;
        },

        async saveModal() {
            let res, data;
            if (this.modalMode === 'addMainPart') {
                res = await fetch('/master-data/yields/part', {
                    method: 'POST',
                    headers: { 'Content-Type': 'application/json', 'X-CSRF-TOKEN': this.csrfToken },
                    body: JSON.stringify({ name: this.formData.name, yield_percent: this.formData.yield })
                });
                data = await res.json();
                this.mainParts.push({ id: data.id, name: data.name, yield: data.yield_percent, hasProcesses: false });
                
            } else if (this.modalMode === 'editPart') {
                res = await fetch('/master-data/yields/part/' + this.editingData.id, {
                    method: 'PUT',
                    headers: { 'Content-Type': 'application/json', 'X-CSRF-TOKEN': this.csrfToken },
                    body: JSON.stringify({ name: this.formData.name, yield_percent: this.formData.yield })
                });
                data = await res.json();
                const index = this.mainParts.findIndex(p => p.id === this.editingData.id);
                if (index !== -1) {
                    this.mainParts[index].name = data.name;
                    this.mainParts[index].yield = data.yield_percent;
                }
                
            } else if (this.modalMode === 'addProcess') {
                if (this.selectedPart) {
                    if (!this.processesData[this.selectedPart.name]) {
                        this.processesData[this.selectedPart.name] = [];
                    }
                    const newNumber = this.processesData[this.selectedPart.name].length + 1;
                    res = await fetch('/master-data/yields/process', {
                        method: 'POST',
                        headers: { 'Content-Type': 'application/json', 'X-CSRF-TOKEN': this.csrfToken },
                        body: JSON.stringify({ 
                            yield_part_id: this.selectedPart.id, 
                            process_number: newNumber,
                            name: this.formData.name || ('Process ' + newNumber + ' Output'),
                            yield_percent: this.formData.yield || 100
                        })
                    });
                    data = await res.json();
                    this.processesData[this.selectedPart.name].push({
                        id: data.id,
                        process_number: data.process_number,
                        items: data.items.map(item => ({
                            id: item.id, name: item.name, yield: item.yield_percent, type: item.type
                        }))
                    });
                    
                    const partIndex = this.mainParts.findIndex(p => p.id === this.selectedPart.id);
                    if (partIndex !== -1) {
                        this.mainParts[partIndex].hasProcesses = true;
                        this.selectedPart.hasProcesses = true;
                    }
                }
            } else if (this.modalMode === 'addItem') {
                if (this.selectedPart && this.editingProcess) {
                    res = await fetch('/master-data/yields/item', {
                        method: 'POST',
                        headers: { 'Content-Type': 'application/json', 'X-CSRF-TOKEN': this.csrfToken },
                        body: JSON.stringify({ 
                            yield_process_id: this.editingProcess.id, 
                            name: this.formData.name,
                            yield_percent: this.formData.yield,
                            type: this.formData.type
                        })
                    });
                    data = await res.json();
                    
                    const processIndex = this.processesData[this.selectedPart.name].findIndex(p => p.id === this.editingProcess.id);
                    if (processIndex !== -1) {
                        this.processesData[this.selectedPart.name][processIndex].items.push({
                            id: data.id,
                            name: data.name,
                            yield: data.yield_percent,
                            type: data.type
                        });
                    }
                }
            }
            this.closeModal();
        },

        async deletePart(part) {
            if(confirm('Are you sure you want to delete ' + part.name + '?')) {
                await fetch('/master-data/yields/part/' + part.id, {
                    method: 'DELETE',
                    headers: { 'X-CSRF-TOKEN': this.csrfToken }
                });
                const index = this.mainParts.findIndex(p => p.id === part.id);
                if (index !== -1) {
                    this.mainParts.splice(index, 1);
                }
                if (this.selectedPart && this.selectedPart.id === part.id) {
                    this.selectedPart = null;
                }
            }
        },

        async deleteItem(process, item) {
            if(confirm('Are you sure you want to delete this item?')) {
                await fetch('/master-data/yields/item/' + item.id, {
                    method: 'DELETE',
                    headers: { 'X-CSRF-TOKEN': this.csrfToken }
                });
                const processIndex = this.processesData[this.selectedPart.name].findIndex(p => p.id === process.id);
                if (processIndex !== -1) {
                    const itemIndex = this.processesData[this.selectedPart.name][processIndex].items.findIndex(i => i.id === item.id);
                    if(itemIndex !== -1) {
                        this.processesData[this.selectedPart.name][processIndex].items.splice(itemIndex, 1);
                    }
                }
            }
        },

        async deleteProcess(process) {
            if(confirm('Are you sure you want to delete Process ' + (process.process_number || process.id) + '?')) {
                await fetch('/master-data/yields/process/' + process.id, {
                    method: 'DELETE',
                    headers: { 'X-CSRF-TOKEN': this.csrfToken }
                });
                const processIndex = this.processesData[this.selectedPart.name].findIndex(p => p.id === process.id);
                if (processIndex !== -1) {
                    this.processesData[this.selectedPart.name].splice(processIndex, 1);
                    
                    if (this.processesData[this.selectedPart.name].length === 0) {
                        const partIndex = this.mainParts.findIndex(p => p.id === this.selectedPart.id);
                        if (partIndex !== -1) {
                            this.mainParts[partIndex].hasProcesses = false;
                            this.selectedPart.hasProcesses = false;
                        }
                    }
                }
            }
        }
    }))
})
</script>
@endsection
