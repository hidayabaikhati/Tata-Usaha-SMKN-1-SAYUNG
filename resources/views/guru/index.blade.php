@forelse($tendiks as $key => $item)
    @php
        // LOGIKA PERMANEN: Mengambil status langsung dari database
        $showAlert = (bool) $item->is_new_duplicate;
        
        // Penentuan Route Detail secara dinamis
        $showRoute = Request::is('guru*') ? 'guru.show' : 'tenaga-pendidik.show';
    @endphp

    <tr class="{{ $showAlert ? 'bg-row-alert' : '' }}">
        {{-- NO --}}
        <td class="ps-3 text-center text-muted">{{ $tendiks->firstItem() + $key }}</td>

        {{-- BIODATA --}}
        <td>
            <div class="fw-bold text-dark">{{ $item->nama }}</div>
            <small class="text-muted">
                {{ $item->jk }} • {{ $item->tanggal_lahir }}
            </small>
        </td>

        {{-- IDENTITAS (PRIORITAS NUPTK) --}}
        <td>
            <div class="d-flex flex-column" style="font-size: 0.85rem;">
                @if($item->nuptk)
                    <span class="text-primary fw-bold">
                        <i class="bi bi-card-heading me-1"></i>NUPTK: {{ $item->nuptk }}
                    </span>
                @endif
                <span><strong>NIP :</strong> {{ $item->nip ?? '-' }}</span>
                <span class="text-muted"><strong>NIK :</strong> {{ $item->nik ?? '-' }}</span>
            </div>
        </td>

        {{-- INFO LAINNYA --}}
        <td>
            <small class="d-block">{{ $item->hp ?? '-' }}</small>
            <span class="badge bg-info text-dark mt-1" style="font-size:0.65rem">
                {{ $item->status_kepegawaian }}
            </span>
        </td>

        {{-- KETERANGAN (BUTTON SOLID DUPLIKAT) --}}
        <td class="text-center">
            @if($showAlert)
                <div class="btn-duplikat-solid shadow-sm">
                    <i class="bi bi-gear-fill"></i>
                    <span>DUPLIKAT</span>
                </div>
            @else
                <span class="text-muted small">-</span>
            @endif
        </td>

        {{-- AKSI --}}
        <td class="text-center">
            <div class="d-flex justify-content-center align-items-center gap-2">
                @if($showAlert)
                    <div class="animate-bell" data-bs-toggle="tooltip" title="Data Duplikat Terdeteksi">
                        <i class="bi bi-bell-fill text-danger fs-5"></i>
                    </div>
                @endif
                
                <a href="{{ route($showRoute, $item->id) }}" 
                   class="btn btn-sm {{ $showAlert ? 'btn-danger' : 'btn-outline-primary' }} rounded-pill px-4 fw-bold shadow-sm">
                    Detail
                </a>
            </div>
        </td>
    </tr>
@empty
    <tr>
        <td colspan="6" class="text-center py-5">
            <div class="text-muted">
                <i class="bi bi-inbox fs-1 d-block mb-2"></i>
                Tidak ada data ditemukan.
            </div>
        </td>
    </tr>
@endforelse