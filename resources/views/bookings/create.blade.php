<x-app-layout>
    <div class="py-20 min-h-screen flex items-center bg-transparent">
        <div class="max-w-xl mx-auto w-full px-6">
            <div class="text-center mb-10">
                <h2 class="text-4xl font-black text-sun-gold font-bloodmoon uppercase tracking-[0.3em] drop-shadow-[0_0_10px_rgba(197,164,57,0.5)]">Book an Appointment</h2>
                <p class="text-red-600/80 mt-2 font-bold uppercase tracking-widest text-xs font-bloodmoon">Select the perfect moment for your ritual</p>
            </div>

            <div class="bg-[#1a1a1a]/80 backdrop-blur-xl p-10 rounded-[2.5rem] shadow-[0_0_50px_rgba(140,22,22,0.3)] border border-sun-gold/20 relative overflow-hidden">
                <form action="{{ route('bookings.store') }}" method="POST" class="space-y-8 relative z-10">
                    @csrf
                    <div>
                        <label class="block text-xs font-black text-sun-gold/70 uppercase tracking-[0.2em] mb-3 ml-1 font-bloodmoon">Reservation Date</label>
                        <input type="date" name="reservation_date" min="{{ date('Y-m-d') }}"
                               class="w-full p-4 bg-black/40 border border-sun-gold/30 rounded-2xl focus:ring-2 focus:ring-sun-gold text-white shadow-inner font-bloodmoon transition-all" 
                               style="color-scheme: dark;" required>
                    </div>

                    <div>
                        <label class="block text-xs font-black text-sun-gold/70 uppercase tracking-[0.2em] mb-3 ml-1 font-bloodmoon">Available Schedule</label>
                        <select name="reservation_time" class="w-full p-4 bg-black/40 border border-sun-gold/30 rounded-2xl focus:ring-2 focus:ring-sun-gold text-white shadow-inner font-bloodmoon cursor-pointer transition-all" required>
                            <option value="" class="bg-[#1a1a1a]">Select timeframe</option>
                            @foreach(['09:00', '10:00', '11:00', '12:00', '14:00', '15:00', '16:00', '17:00'] as $time)
                                <option value="{{ $time }}" class="bg-[#1a1a1a]">{{ $time }} HRS</option>
                            @endforeach
                        </select>
                    </div>

                    <div class="pt-4 text-center font-bloodmoon">
                        <button type="submit" class="w-full bg-blood-red text-sun-gold font-black py-5 rounded-2xl hover:bg-red-800 transition-all shadow-[0_0_30px_rgba(140,22,22,0.5)] border-2 border-sun-gold/50 uppercase tracking-[0.2em]">
                            Confirm Appointment
                        </button>
                        <a href="{{ route('bookings.index') }}" class="inline-block mt-8 text-red-600/60 hover:text-sun-gold font-bold transition-all uppercase tracking-widest text-xs underline underline-offset-4">
                            ← Back to My Bookings
                        </a>
                    </div>
                </form>
            </div>
        </div>
    </div>
</x-app-layout>