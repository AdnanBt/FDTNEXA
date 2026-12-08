
<x-app-layout>
    <div class="min-h-screen bg-[#0B1220] px-4 py-12 text-slate-100">
        <div class="mx-auto max-w-xl">

            <div class="overflow-hidden rounded-2xl border border-slate-700 bg-[#111C2D] shadow-2xl">

                <div class="border-b border-slate-700 px-8 py-8 text-center">
                    <h1 class="text-3xl font-extrabold tracking-wide text-cyan-400">
                        FDTNexa
                    </h1>
                    <p class="mt-2 text-sm text-slate-400">
                        Geotechnical Engineering Software
                    </p>
                </div>

                <div class="px-8 py-10">

                    <div class="mb-7 text-center">
                        <div class="mx-auto mb-5 flex h-16 w-16 items-center justify-center rounded-full bg-cyan-500/10">
                            <svg class="h-8 w-8 text-cyan-400"
                                 fill="none"
                                 stroke="currentColor"
                                 viewBox="0 0 24 24">
                                <path stroke-linecap="round"
                                      stroke-linejoin="round"
                                      stroke-width="1.8"
                                      d="M17 20h5v-2a4 4 0 00-5.5-3.7M9 20H2v-2a4 4 0 017.5-2M16 3.1a4 4 0 010 7.8M8 3.1a4 4 0 000 7.8M12 14a4 4 0 100-8 4 4 0 000 8z"/>
                            </svg>
                        </div>

                        <h2 class="text-2xl font-bold text-white">
                            You're Invited!
                        </h2>

                        <p class="mt-3 leading-7 text-slate-400">
                            You have been invited to join a company workspace on FDTNexa.
                        </p>
                    </div>

                    <div class="rounded-xl border border-slate-700 bg-[#0B1220] p-5">
                        <p class="text-xs font-semibold uppercase tracking-wider text-slate-500">
                            Company
                        </p>

                        <p class="mt-1 text-lg font-bold text-cyan-400">
                            {{ $invitation->company->name }}
                        </p>

                        <div class="mt-5">
                            <p class="text-xs font-semibold uppercase tracking-wider text-slate-500">
                                Invited email
                            </p>

                            <p class="mt-1 break-all text-slate-200">
                                {{ $invitation->email }}
                            </p>
                        </div>

                        <div class="mt-5">
                            <p class="text-xs font-semibold uppercase tracking-wider text-slate-500">
                                Invitation expires
                            </p>

                            <p class="mt-1 text-slate-200">
                                {{ $invitation->expires_at->format('d M Y, h:i A') }}
                            </p>
                        </div>
                    </div>

                    <div class="mt-7">
                        <form method="POST"
                              action="{{ route('company.invitations.accept', ['token' => $token]) }}">
                            @csrf

                            <button type="submit"
                                class="w-full rounded-xl bg-cyan-500 px-6 py-4 font-bold text-[#07111f] transition hover:bg-cyan-400 focus:outline-none focus:ring-2 focus:ring-cyan-400 focus:ring-offset-2 focus:ring-offset-[#111C2D]">
                                Accept Invitation
                            </button>
                        </form>
                    </div>

                    <p class="mt-5 text-center text-xs leading-6 text-slate-500">
                        By accepting, you will join this company as a technician.
                        Your company administrator manages your access.
                    </p>

                </div>

                <div class="border-t border-slate-700 px-6 py-5 text-center">
                    <p class="text-xs text-slate-500">
                        © {{ date('Y') }} FDTNexa · Geotechnical Engineering Software
                    </p>
                </div>

            </div>

        </div>
    </div>
</x-app-layout>
