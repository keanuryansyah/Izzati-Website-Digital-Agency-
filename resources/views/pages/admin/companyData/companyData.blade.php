@extends('layouts.sidebar')

@section('content')
<section id="sec-company-settings" x-data="companyRepeater()">
    <form action="{{ route('company.update') }}" method="POST">
        @csrf @method('PUT')

        <div class="header-flex">
            <div class="title-group">
                <h3>Company Data Settings</h3>
                <p>Kelola semua kontak dan media sosial perusahaan di satu tempat.</p>
            </div>
            <button type="submit" class="btn-brutal">Update Data</button>
        </div>

        <div class="settings-grid">
            <!-- 1. WHATSAPP -->
            <div class="dashboard-card">
                <div class="card-head">
                    <h4>WhatsApp Numbers</h4>
                </div>
                <template x-for="(item, index) in whatsapps" :key="index">
                    <div class="repeater-row">
                        <input type="text" :name="'whatsapps['+index+'][label]'" x-model="item.label" placeholder="Label Admin">
                        <input type="text" :name="'whatsapps['+index+'][number]'" x-model="item.number" placeholder="62812...">
                        <button type="button" @click="removeField('whatsapps', index)" class="btn-del">&times;</button>
                    </div>
                </template>
                <button type="button" @click="addField('whatsapps')" class="btn-add">+ Add Number</button>
            </div>

            <!-- 2. EMAILS -->
            <div class="dashboard-card">
                <div class="card-head">
                    <h4>Official Emails</h4>
                </div>
                <template x-for="(item, index) in emails" :key="index">
                    <div class="repeater-row">
                        <input type="email" :name="'emails['+index+']'" x-model="emails[index]" placeholder="email@company.com">
                        <button type="button" @click="removeField('emails', index)" class="btn-del">&times;</button>
                    </div>
                </template>
                <button type="button" @click="addField('emails')" class="btn-add">+ Add Email</button>
            </div>

            <!-- 3. INSTAGRAM -->
            <div class="dashboard-card">
                <div class="card-head">
                    <h4>Instagram Accounts</h4>
                </div>
                <template x-for="(item, index) in instagrams" :key="index">
                    <div class="repeater-row">
                        <input type="text" :name="'instagrams['+index+']'" x-model="instagrams[index]" placeholder="Username IG">
                        <button type="button" @click="removeField('instagrams', index)" class="btn-del">&times;</button>
                    </div>
                </template>
                <button type="button" @click="addField('instagrams')" class="btn-add">+ Add Instagram</button>
            </div>

            <!-- 4. YOUTUBE (TAMBAHAN BARU) -->
            <div class="dashboard-card">
                <div class="card-head">
                    <h4>YouTube Channels</h4>
                </div>
                <template x-for="(item, index) in youtubes" :key="index">
                    <div class="repeater-row">
                        <input type="text" :name="'youtubes['+index+']'" x-model="youtubes[index]" placeholder="URL Channel">
                        <button type="button" @click="removeField('youtubes', index)" class="btn-del">&times;</button>
                    </div>
                </template>
                <button type="button" @click="addField('youtubes')" class="btn-add">+ Add YouTube</button>
            </div>

            <!-- 5. TIKTOK (TAMBAHAN BARU) -->
            <div class="dashboard-card">
                <div class="card-head">
                    <h4>TikTok Accounts</h4>
                </div>
                <template x-for="(item, index) in tiktoks" :key="index">
                    <div class="repeater-row">
                        <input type="text" :name="'tiktoks['+index+']'" x-model="tiktoks[index]" placeholder="Username TikTok">
                        <button type="button" @click="removeField('tiktoks', index)" class="btn-del">&times;</button>
                    </div>
                </template>
                <button type="button" @click="addField('tiktoks')" class="btn-add">+ Add TikTok</button>
            </div>

            <!-- 6. ADDRESSES (FULL WIDTH) -->
            <div class="dashboard-card full-width">
                <div class="card-head">
                    <h4>Office Addresses</h4>
                </div>
                <template x-for="(item, index) in addresses" :key="index">
                    <div class="repeater-row align-top">
                        <div class="col">
                            <input type="text" :name="'addresses['+index+'][name]'" x-model="item.name" placeholder="Nama Kantor (ex: Kantor Pusat)">
                            <textarea :name="'addresses['+index+'][detail]'" x-model="item.detail" placeholder="Alamat lengkap..."></textarea>
                        </div>
                        <button type="button" @click="removeField('addresses', index)" class="btn-del">&times;</button>
                    </div>
                </template>
                <button type="button" @click="addField('addresses')" class="btn-add">+ Add Address</button>
            </div>
        </div>
    </form>
</section>

<!-- Include Alpine.js -->
<script src="https://unpkg.com/alpinejs@3.x.x/dist/cdn.min.js" defer></script>

<script>
    function companyRepeater() {
        return {
            whatsapps: @json($setting->whatsapps ?? [['label' => '', 'number' => '']]),
            emails: @json($setting->emails ?? ['']),
            instagrams: @json($setting->instagrams ?? ['']),
            youtubes: @json($setting->youtubes ?? ['']), // Tambah ini
            tiktoks: @json($setting->tiktoks ?? ['']),   // Tambah ini
            addresses: @json($setting->addresses ?? [['name' => '', 'detail' => '']]),

            addField(type) {
                if (type === 'whatsapps') this.whatsapps.push({ label: '', number: '' });
                else if (type === 'addresses') this.addresses.push({ name: '', detail: '' });
                else this[type].push('');
            },
            removeField(type, index) {
                this[type].splice(index, 1);
            }
        }
    }
</script>
@endsection