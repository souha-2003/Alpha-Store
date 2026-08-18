@php
    $namePrefix = config('role-permession.ui.route_name_prefix', 'role-permession.');
@endphp

<div class="card-body">
    <div class="form-group mb-4">
        <label for="name" class="font-weight-bold text-dark" style="font-size: 1.05rem;">
            Role Name <span class="text-danger">*</span>
        </label>
        <input class="form-control @error('name') is-invalid @enderror"
               id="name"
               type="text"
               name="name"
               value="{{ old('name', $role->name ?? '') }}"
               required
               maxlength="255"
               placeholder="e.g. Manager, Supervisor, Editor">
        @error('name')
            <div class="invalid-feedback">{{ $message }}</div>
        @enderror
    </div>

    <div class="form-group mt-4">
        <label class="font-weight-bold text-dark" style="font-size: 1.05rem;">Permissions & Abilities</label>
        <p class="text-muted small mb-3">
            Select <span class="text-success font-weight-bold">Allow</span>, <span class="text-danger font-weight-bold">Deny</span>, or leave as <span class="text-secondary font-weight-bold">Inherit</span> for each ability.
        </p>

        @foreach ($grouped as $group => $abilities)
            <div class="card card-outline card-secondary mb-3 shadow-none border">
                <div class="card-header py-2 bg-light d-flex align-items-center">
                    <h5 class="card-title font-weight-bold mb-0 text-dark" style="font-size: 1rem;">
                        <i class="fas fa-shield-alt mr-2 text-primary"></i> {{ $group }}
                    </h5>
                </div>
                <div class="card-body p-0">
                    <table class="table table-hover mb-0">
                        <tbody>
                            @foreach ($abilities as $code => $label)
                                @php
                                    $current = old("abilities.$code", $selected[$code] ?? 'inherit');
                                @endphp
                                <tr>
                                    <td class="align-middle pl-3" style="width: 50%;">
                                        <div class="font-weight-bold text-dark" style="font-size: 0.95rem;">
                                            {{ $label }}
                                        </div>
                                        <span class="badge badge-light border text-muted px-2 py-1 mt-1 font-weight-normal">
                                            {{ $code }}
                                        </span>
                                    </td>
                                    <td class="align-middle text-right pr-3">
                                        <div class="d-inline-flex gap-2 align-items-center">
                                            {{-- Allow --}}
                                            <label class="custom-ability-btn btn-allow {{ $current === 'allow' ? 'selected' : '' }}">
                                                <input type="radio" name="abilities[{{ $code }}]" value="allow" {{ $current === 'allow' ? 'checked' : '' }} class="d-none">
                                                <i class="fas fa-check mr-1"></i> Allow
                                            </label>

                                            {{-- Deny --}}
                                            <label class="custom-ability-btn btn-deny {{ $current === 'deny' ? 'selected' : '' }}">
                                                <input type="radio" name="abilities[{{ $code }}]" value="deny" {{ $current === 'deny' ? 'checked' : '' }} class="d-none">
                                                <i class="fas fa-times mr-1"></i> Deny
                                            </label>

                                            {{-- Inherit --}}
                                            <label class="custom-ability-btn btn-inherit {{ $current === 'inherit' ? 'selected' : '' }}">
                                                <input type="radio" name="abilities[{{ $code }}]" value="inherit" {{ $current === 'inherit' ? 'checked' : '' }} class="d-none">
                                                <i class="fas fa-minus mr-1"></i> Inherit
                                            </label>
                                        </div>
                                    </td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
            </div>
        @endforeach

        @if (empty($grouped))
            <div class="alert alert-warning">
                <i class="fas fa-exclamation-triangle mr-1"></i> No abilities found in <code>config/role-permession.php</code>.
            </div>
        @endif
    </div>
</div>

@push('styles')
<style>
    .custom-ability-btn {
        display: inline-flex;
        align-items: center;
        padding: 5px 12px;
        margin: 0 3px;
        font-size: 13px;
        font-weight: 600;
        border-radius: 6px;
        cursor: pointer;
        border: 1px solid #ced4da;
        background-color: #fff;
        color: #495057;
        transition: all 0.2s ease;
        user-select: none;
    }

    .custom-ability-btn:hover {
        background-color: #f1f3f5;
    }

    /* Allow Active State */
    .custom-ability-btn.btn-allow:hover {
        border-color: #28a745;
        color: #28a745;
    }
    .custom-ability-btn.btn-allow.selected {
        background-color: #28a745 !important;
        border-color: #28a745 !important;
        color: #fff !important;
        box-shadow: 0 2px 4px rgba(40, 167, 69, 0.3);
    }

    /* Deny Active State */
    .custom-ability-btn.btn-deny:hover {
        border-color: #dc3545;
        color: #dc3545;
    }
    .custom-ability-btn.btn-deny.selected {
        background-color: #dc3545 !important;
        border-color: #dc3545 !important;
        color: #fff !important;
        box-shadow: 0 2px 4px rgba(220, 53, 69, 0.3);
    }

    /* Inherit Active State */
    .custom-ability-btn.btn-inherit:hover {
        border-color: #6c757d;
        color: #6c757d;
    }
    .custom-ability-btn.btn-inherit.selected {
        background-color: #6c757d !important;
        border-color: #6c757d !important;
        color: #fff !important;
    }
</style>
@endpush

@push('scripts')
<script>
    document.addEventListener('DOMContentLoaded', function () {
        document.querySelectorAll('.custom-ability-btn input[type="radio"]').forEach(function (radio) {
            radio.addEventListener('change', function () {
                const parentRow = this.closest('td');
                parentRow.querySelectorAll('.custom-ability-btn').forEach(btn => btn.classList.remove('selected'));
                this.closest('.custom-ability-btn').classList.add('selected');
            });
        });
    });
</script>
@endpush

