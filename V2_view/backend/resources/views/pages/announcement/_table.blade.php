{{-- Shared table for "my ads", moderation and admin ad management. $actions: list of 'edit', 'delete', 'validate' --}}
<div class="qa-card overflow-hidden">
    <div class="table-responsive">
        <table class="table qa-table">
            <thead>
                <tr>
                    <th>Photo</th>
                    <th>Titre</th>
                    <th>Prix</th>
                    <th>Ville</th>
                    <th>Statut</th>
                    <th>Date</th>
                    <th class="text-end">Actions</th>
                </tr>
            </thead>
            <tbody>
                @foreach ($announcement as $ann)
                    <tr>
                        <td><img class="qa-thumb" src="{{ $ann->cover_url }}" alt=""></td>
                        <td>
                            <a href="{{ route('show_announcement', $ann->id) }}" class="fw-semibold">{{ $ann->title }}</a>
                            <div class="small text-muted">{{ $ann->categoryRelation?->sub_cat }}@if (!empty($showOwner)) · {{ $ann->username }}@endif</div>
                        </td>
                        <td class="text-nowrap fw-semibold">@money($ann->price)</td>
                        <td>{{ $ann->cityRelation?->name }}</td>
                        <td>@include('components.announcement.status', ['ann' => $ann])</td>
                        <td class="text-nowrap">{{ $ann->created_at?->format('d/m/Y') }}</td>
                        <td class="text-end text-nowrap">
                            @if (in_array('validate', $actions))
                                <form action="{{ route('validate_announcement', $ann->id) }}" method="POST" class="d-inline">
                                    @csrf
                                    @method('PUT')
                                    <button type="submit" class="btn btn-sm btn-success">Valider</button>
                                </form>
                            @endif
                            @if (in_array('edit', $actions))
                                <a href="{{ route('edit_announcements', $ann->id) }}" class="btn btn-sm btn-outline-primary">Modifier</a>
                            @endif
                            @if (in_array('delete', $actions))
                                <form action="{{ route('delete_announcements', $ann->id) }}" method="POST" class="d-inline"
                                    onsubmit="return confirm('Supprimer cette annonce ?')">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="btn btn-sm btn-outline-danger">Supprimer</button>
                                </form>
                            @endif
                        </td>
                    </tr>
                @endforeach
            </tbody>
        </table>
    </div>
</div>
<div class="d-flex justify-content-center mt-4">
    {{ $announcement->links('vendor.pagination.bootstrap-5') }}
</div>
