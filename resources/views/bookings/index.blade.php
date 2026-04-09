<x-app-layout>
    <div class="py-12 min-h-screen bg-transparent">
        <div class="max-w-5xl mx-auto sm:px-6 lg:px-8">
            <div class="flex justify-between items-center mb-10 border-b border-sun-gold/20 pb-8">
                <div>
                    <h1 class="text-4xl font-black text-sun-gold font-bloodmoon tracking-[0.2em] uppercase drop-shadow-[0_0_8px_rgba(197,164,57,0.4)]">My Appointments</h1>
                    <p class="text-red-600 mt-2 font-bold tracking-widest uppercase text-xs font-bloodmoon">Manage your schedules and active reservations.</p>
                </div>
                <a href="{{ route('bookings.create') }}" class="bg-blood-red text-sun-gold px-8 py-3 rounded-full font-black uppercase tracking-widest text-xs font-bloodmoon hover:bg-red-800 transition-all transform hover:scale-105 shadow-[0_0_20px_rgba(140,22,22,0.4)] border border-sun-gold/50">
                    + New Booking
                </a>
            </div>

            <div class="grid grid-cols-1 md:grid-cols-2 gap-8">
                @forelse($bookings as $booking)
                    <div class="bg-[#1a1a1a]/60 backdrop-blur-xl p-8 rounded-[2rem] border border-sun-gold/20 hover:border-sun-gold/60 transition-all duration-500 shadow-2xl relative overflow-hidden group">
                        <div class="relative">
                            <div class="flex items-center mb-6">
                                <span class="bg-blood-red/20 text-sun-gold text-[10px] font-black px-4 py-1.5 rounded-full tracking-[0.2em] uppercase border border-sun-gold/20 font-bloodmoon">
                                    {{ $booking->status }}
                                </span>
                            </div>
                            <div class="space-y-6">
                                <div class="flex items-center">
                                    <span class="text-3xl mr-4 filter drop-shadow-[0_0_5px_rgba(197,164,57,0.5)]">📅</span>
                                    <div>
                                        <p class="text-[10px] text-red-600/60 uppercase font-black tracking-[0.2em] font-bloodmoon">Ritual Date</p>
                                        <p class="text-xl font-bold text-sun-gold font-bloodmoon tracking-wider">
                                            {{ \Carbon\Carbon::parse($booking->reservation_date)->format('M d, Y') }}
                                        </p>
                                    </div>
                                </div>
                                <div class="flex items-center">
                                    <span class="text-3xl mr-4 filter drop-shadow-[0_0_5px_rgba(197,164,57,0.5)]">⏰</span>
                                    <div>
                                        <p class="text-[10px] text-red-600/60 uppercase font-black tracking-[0.2em] font-bloodmoon">Appointed Time</p>
                                        <p class="text-xl font-bold text-sun-gold font-bloodmoon tracking-wider">
                                            {{ \Carbon\Carbon::parse($booking->reservation_time)->format('H:i') }} HRS
                                        </p>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                @empty
                    <div class="col-span-full bg-[#1a1a1a]/40 p-20 rounded-[3rem] text-center border-2 border-dashed border-sun-gold/10 font-bloodmoon">
                        <h3 class="text-2xl font-bold text-sun-gold/40 uppercase tracking-widest">No Records Found</h3>
                        <p class="text-red-600/30 mt-2 font-bold uppercase text-xs">Your future appointments will appear here.</p>
                    </div>
                @endforelse
            </div>
        </div>
    </div>
</x-app-layout>