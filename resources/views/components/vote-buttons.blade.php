@props(['votable', 'voteScore' => null, 'userVote' => null])

@php
    $votableType = get_class($votable);
    $votableId = $votable->id;
    $currentScore = $voteScore ?? ($votable->votes()->sum('value') ?? 0);
    $currentUserVote = $userVote ?? ($votable->votes()->where('user_id', auth()->id())->first()?->value ?? null);
    
@endphp

<div class="flex flex-col items-center gap-1" 
     x-data="{
         score: {{ $currentScore }},
         userVote: {{ $currentUserVote !== null ? $currentUserVote : 'null' }},
         loading: false,
         async vote(value) {
             if (this.loading) return;
             this.loading = true;
             try {
                 const response = await fetch('{{ route('votes.store') }}', {
                     method: 'POST',
                     headers: {
                         'Content-Type': 'application/json',
                         'X-CSRF-TOKEN': '{{ csrf_token() }}'
                     },
                     body: JSON.stringify({
                         votable_type: '{{ $votableType }}',
                         votable_id: {{ $votableId }},
                         value: value
                     })
                 });
                 
                 const data = await response.json();
                 if (data.success) {
                     this.score = data.vote_score;
                     this.userVote = data.user_vote;
                 }
             } catch (error) {
                 console.error('Error voting:', error);
             } finally {
                 this.loading = false;
             }
         }
     }">
    <button 
        @click="vote(1)"
        :class="userVote === 1 ? 'text-green-600 bg-green-50' : 'text-gray-500 hover:text-green-600'"
        class="p-2 rounded transition"
        :disabled="loading">
        <svg class="w-5 h-5" fill="currentColor" viewBox="0 0 20 20">
            <path fill-rule="evenodd" d="M14.707 12.707a1 1 0 01-1.414 0L10 9.414l-3.293 3.293a1 1 0 01-1.414-1.414l4-4a1 1 0 011.414 0l4 4a1 1 0 010 1.414z" clip-rule="evenodd"/>
        </svg>
    </button>
    
    <span class="font-semibold" x-text="score"></span>
    
    <button 
        @click="vote(-1)"
        :class="userVote === -1 ? 'text-red-600 bg-red-50' : 'text-gray-500 hover:text-red-600'"
        class="p-2 rounded transition"
        :disabled="loading">
        <svg class="w-5 h-5" fill="currentColor" viewBox="0 0 20 20">
            <path fill-rule="evenodd" d="M5.293 7.293a1 1 0 011.414 0L10 10.586l3.293-3.293a1 1 0 111.414 1.414l-4 4a1 1 0 01-1.414 0l-4-4a1 1 0 010-1.414z" clip-rule="evenodd"/>
        </svg>
    </button>
</div>


