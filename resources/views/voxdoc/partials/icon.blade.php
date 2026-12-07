@php $a = 'width="'.($s ?? 24).'" height="'.($s ?? 24).'" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"'; @endphp
@switch($n)
@case('mic') <svg {!! $a !!}><rect x="9" y="3" width="6" height="12" rx="3"/><path d="M5 11a7 7 0 0 0 14 0M12 18v3"/></svg> @break
@case('book') <svg {!! $a !!}><path d="M4 5a2 2 0 0 1 2-2h13v16H6a2 2 0 0 0-2 2z"/><path d="M4 19V5M9 8h6"/></svg> @break
@case('team') <svg {!! $a !!}><circle cx="9" cy="8" r="3"/><circle cx="17" cy="9" r="2.5"/><path d="M3 20a6 6 0 0 1 12 0M15 15a5 5 0 0 1 6 5"/></svg> @break
@case('chat') <svg {!! $a !!}><path d="M4 5h16v11H9l-5 4z"/><path d="M8 9h8M8 12h5"/></svg> @break
@case('interview') <svg {!! $a !!}><path d="M12 3v4M8 5l8 0"/><rect x="8" y="7" width="8" height="8" rx="4"/><path d="M12 15v6M9 21h6"/></svg> @break
@case('check') <svg {!! $a !!}><path d="M5 12.5l4.5 4.5L19 7.5"/></svg> @break
@case('plus') <svg {!! $a !!}><path d="M12 5v14M5 12h14"/></svg> @break
@case('play') <svg {!! $a !!} fill="currentColor" stroke="none"><path d="M8 5v14l11-7z"/></svg> @break
@case('upload') <svg {!! $a !!}><path d="M12 16V4M7 9l5-5 5 5M4 20h16"/></svg> @break
@case('lock') <svg {!! $a !!}><rect x="5" y="11" width="14" height="9" rx="2"/><path d="M8 11V8a4 4 0 0 1 8 0v3"/></svg> @break
@case('trash') <svg {!! $a !!}><path d="M4 7h16M9 7V4h6v3M6 7l1 13h10l1-13"/></svg> @break
@case('wallet') <svg {!! $a !!}><rect x="3" y="6" width="18" height="13" rx="3"/><path d="M16 12.5h2M3 10h18"/></svg> @break
@case('left') <svg {!! $a !!}><path d="M15 5l-7 7 7 7"/></svg> @break
@case('right') <svg {!! $a !!}><path d="M9 5l7 7-7 7"/></svg> @break
@case('logo') <svg {!! $a !!} stroke="none" fill="#ffb81c"><rect x="3" y="9" width="2.6" height="6" rx="1.3"/><rect x="7.4" y="5" width="2.6" height="14" rx="1.3"/><rect x="11.8" y="7.5" width="2.6" height="9" rx="1.3"/><rect x="16.2" y="3" width="2.6" height="18" rx="1.3"/><rect x="20.4" y="10" width="2.2" height="4" rx="1.1" transform="translate(-1 0)"/></svg> @break
@endswitch
