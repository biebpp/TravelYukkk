<x-app-layout>
    <x-slot name="header">
        <div class="flex flex-col md:flex-row w-full justify-between items-start md:items-center gap-4">
            <h2 class="font-bold text-2xl text-slate-900 dark:text-white leading-tight whitespace-nowrap">
                {{ __('Transaction & Financial Report') }}
            </h2>
            <div class="flex items-center gap-2 sm:gap-3 w-full md:w-auto justify-end">
                <x-search-bar :action="route('admin.transactions')" placeholder="Search transactions..." />
            </div>
        </div>
    </x-slot>

    <div class="space-y-6">
        <!-- Top Financial Metric Cards -->
        <div class="grid grid-cols-1 md:grid-cols-3 gap-5">
            <!-- Income Card -->
            <div class="bg-white dark:bg-slate-800 rounded-2xl p-6 border border-slate-200/80 dark:border-slate-700 shadow-sm flex items-center justify-between">
                <div>
                    <span class="text-xs font-bold text-slate-400 uppercase tracking-wider block">Total Income (Revenue)</span>
                    <p class="text-2xl font-black text-emerald-600 dark:text-emerald-400 mt-1">
                        Rp {{ number_format($total, 0, ',', '.') }}
                    </p>
                    <p class="text-[11px] text-slate-400 mt-1">Gross earnings from all transactions</p>
                </div>
                <div class="w-12 h-12 rounded-2xl bg-emerald-50 dark:bg-emerald-950/60 text-emerald-600 dark:text-emerald-400 flex items-center justify-center shrink-0">
                    <x-lucide-arrow-down-left class="w-6 h-6" />
                </div>
            </div>

            <!-- Outcome Card -->
            <div class="bg-white dark:bg-slate-800 rounded-2xl p-6 border border-slate-200/80 dark:border-slate-700 shadow-sm flex items-center justify-between">
                <div>
                    <span class="text-xs font-bold text-slate-400 uppercase tracking-wider block">Total Outcome (Operational Cost)</span>
                    <p class="text-2xl font-black text-rose-600 dark:text-rose-400 mt-1">
                        Rp {{ number_format($outcome, 0, ',', '.') }}
                    </p>
                    <p class="text-[11px] text-slate-400 mt-1">Direct booking expenses & vendor costs</p>
                </div>
                <div class="w-12 h-12 rounded-2xl bg-rose-50 dark:bg-rose-950/60 text-rose-600 dark:text-rose-400 flex items-center justify-center shrink-0">
                    <x-lucide-arrow-up-right class="w-6 h-6" />
                </div>
            </div>

            <!-- Net Profit Card -->
            <div class="bg-white dark:bg-slate-800 rounded-2xl p-6 border border-slate-200/80 dark:border-slate-700 shadow-sm flex items-center justify-between">
                <div>
                    <span class="text-xs font-bold text-slate-400 uppercase tracking-wider block">Net Profit</span>
                    <p class="text-2xl font-black {{ $profit >= 0 ? 'text-ocean-4 dark:text-ocean-3' : 'text-rose-600 dark:text-rose-400' }} mt-1">
                        Rp {{ number_format($profit, 0, ',', '.') }}
                    </p>
                    <p class="text-[11px] text-slate-400 mt-1">
                        Margin: <strong class="text-slate-700 dark:text-slate-200">{{ $total > 0 ? round(($profit / $total) * 100, 1) : 0 }}%</strong> of revenue
                    </p>
                </div>
                <div class="w-12 h-12 rounded-2xl bg-ocean-0 dark:bg-slate-700 text-ocean-4 dark:text-ocean-3 flex items-center justify-center shrink-0">
                    <x-lucide-wallet class="w-6 h-6" />
                </div>
            </div>
        </div>

        <!-- Transaction Log Table -->
        <x-table-container>
            <div class="flex items-center justify-between mb-4">
                <div class="flex items-center gap-2">
                    <x-lucide-receipt class="w-5 h-5 text-slate-600 dark:text-slate-300" />
                    <h3 class="text-lg font-bold text-slate-900 dark:text-white">Transaction & Outcome Ledger</h3>
                </div>
                <span class="text-xs text-slate-400">{{ $transactions->count() }} records logged</span>
            </div>

            @forelse ($transactions as $transaction)
                <x-row-card>
                    <div class="w-full flex flex-col lg:flex-row lg:items-center justify-between gap-4">
                        <div class="flex items-start gap-3.5">
                            <div class="w-10 h-10 rounded-xl bg-ocean-0 dark:bg-slate-700 text-ocean-4 dark:text-ocean-3 flex items-center justify-center shrink-0 mt-0.5">
                                <x-lucide-file-text class="w-5 h-5" />
                            </div>

                            <div>
                                <div class="flex items-center gap-2 flex-wrap">
                                    <p class="font-mono font-bold text-sm sm:text-base text-slate-900 dark:text-white">{{ $transaction->id }}</p>
                                    <span class="px-2 py-0.5 rounded-full text-xs font-semibold {{ $transaction->status == 'success' ? 'bg-emerald-100 dark:bg-emerald-950/60 text-emerald-800 dark:text-emerald-300' : 'bg-amber-100 dark:bg-amber-950/60 text-amber-800 dark:text-amber-300' }}">
                                        {{ ucfirst($transaction->status) }}
                                    </span>
                                </div>

                                <div class="flex flex-wrap items-center gap-x-4 gap-y-1 text-xs text-slate-600 dark:text-slate-300 mt-1">
                                    <span><strong>Client:</strong> {{ $transaction->user->name ?? 'Guest' }}</span>
                                    <span><strong>Package:</strong> {{ $transaction->bundle_name }}</span>
                                    <span><strong>Payment:</strong> {{ $transaction->payment }}</span>
                                    <span><strong>Date:</strong> {{ $transaction->created_at ? $transaction->created_at->format('d M Y H:i') : '-' }}</span>
                                </div>
                            </div>
                        </div>

                        <!-- Financial Ledger for this Transaction -->
                        <div class="flex items-center gap-3 sm:gap-4 shrink-0 text-xs sm:text-sm self-end lg:self-center border-t lg:border-t-0 pt-2 lg:pt-0 w-full lg:w-auto justify-between lg:justify-end">
                            <div class="text-right">
                                <span class="text-[10px] uppercase font-bold text-slate-400 block">Income</span>
                                <span class="font-bold text-emerald-600 dark:text-emerald-400">Rp {{ number_format($transaction->nominal, 0, ',', '.') }}</span>
                            </div>

                            <div class="text-right border-l pl-3 border-slate-200 dark:border-slate-700">
                                <span class="text-[10px] uppercase font-bold text-slate-400 block">Outcome</span>
                                <span class="font-bold text-rose-600 dark:text-rose-400">Rp {{ number_format($transaction->outcome, 0, ',', '.') }}</span>
                            </div>

                            <div class="text-right border-l pl-3 border-slate-200 dark:border-slate-700">
                                <span class="text-[10px] uppercase font-bold text-slate-400 block">Profit</span>
                                <span class="font-black {{ $transaction->profit >= 0 ? 'text-ocean-4 dark:text-ocean-3' : 'text-rose-600 dark:text-rose-400' }}">
                                    Rp {{ number_format($transaction->profit, 0, ',', '.') }}
                                </span>
                            </div>
                        </div>
                    </div>
                </x-row-card>
            @empty
                <p class="text-slate-500 dark:text-slate-400 py-6 text-center text-sm">
                    {{ request('search') ? 'No transactions found matching "' . request('search') . '".' : 'No transactions recorded yet.' }}
                </p>
            @endforelse
        </x-table-container>
    </div>
</x-app-layout>
