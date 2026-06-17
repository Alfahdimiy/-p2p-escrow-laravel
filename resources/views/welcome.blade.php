<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>P2P Escrow Portal Simulation</title>
    <script src="https://cdn.jsdelivr.net/npm/@tailwindcss/browser@4"></script>
    <style>
        .glow-green { box-shadow: 0 0 15px rgba(34, 197, 94, 0.2); }
        .glow-amber { box-shadow: 0 0 15px rgba(245, 158, 11, 0.2); }
    </style>
</head>
<body class="bg-slate-900 text-slate-100 font-sans min-h-screen antialiased selection:bg-indigo-500 selection:text-white">

    <header class="border-b border-slate-800 bg-slate-950/50 backdrop-blur-md sticky top-0 z-50">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 h-16 flex items-center justify-between">
            <div class="flex items-center space-x-3">
                <div class="h-9 w-9 bg-indigo-600 rounded-lg flex items-center justify-center font-bold text-white shadow-lg shadow-indigo-600/30">P2P</div>
                <span class="text-lg font-bold tracking-tight bg-gradient-to-r divide-indigo-400 to-cyan-400 bg-clip-text text-transparent">Escrow Engine Studio</span>
            </div>
            <div class="flex items-center space-x-3">
                <span id="authStatusBadge" class="inline-flex items-center px-2.5 py-1 rounded-full text-xs font-medium bg-rose-500/10 text-rose-400 border border-rose-500/20">
                    <span class="w-1.5 h-1.5 mr-1.5 rounded-full bg-rose-500 animate-pulse"></span> Disconnected
                </span>
            </div>
        </div>
    </header>

    <main class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-8 space-y-8">
        
        <div class="grid grid-cols-1 lg:grid-cols-3 gap-8">
            
            <div class="lg:col-span-1 space-y-8">
                
                <section class="bg-slate-950 border border-slate-800 rounded-xl p-6 shadow-xl relative overflow-hidden">
                    <div class="absolute top-0 left-0 w-1 h-full bg-indigo-500"></div>
                    <h2 class="text-sm font-semibold text-slate-400 uppercase tracking-wider mb-4">1. Auth Session Manager</h2>
                    <form id="loginForm" class="space-y-4">
                        <div>
                            <label class="block text-xs font-medium text-slate-400 mb-1">Simulated User Token</label>
                            <input type="text" id="sanctumToken" class="w-full px-3 py-2 bg-slate-900 border border-slate-800 rounded-lg text-sm focus:outline-none focus:border-indigo-500 text-slate-300 placeholder-slate-600" placeholder="Paste bearer token or use form below...">
                        </div>
                        <hr class="border-slate-800">
                        <div>
                            <label class="block text-xs font-medium text-slate-400 mb-1">Email Address</label>
                            <input type="email" id="email" value="buyer@example.com" class="w-full px-3 py-2 bg-slate-900 border border-slate-800 rounded-lg text-sm text-slate-300 focus:outline-none focus:border-indigo-500">
                        </div>
                        <div>
                            <label class="block text-xs font-medium text-slate-400 mb-1">Password</label>
                            <input type="password" id="password" value="password" class="w-full px-3 py-2 bg-slate-900 border border-slate-800 rounded-lg text-sm text-slate-300 focus:outline-none focus:border-indigo-500">
                        </div>
                        <button type="submit" class="w-full py-2.5 px-4 bg-indigo-600 hover:bg-indigo-500 text-white font-medium rounded-lg text-sm transition shadow-lg shadow-indigo-600/20 cursor-pointer">
                            Request Sanctum Token
                        </button>
                    </form>
                </section>

                <section class="bg-slate-950 border border-slate-800 rounded-xl p-6 shadow-xl relative overflow-hidden">
                    <div class="absolute top-0 left-0 w-1 h-full bg-cyan-500"></div>
                    <h2 class="text-sm font-semibold text-slate-400 uppercase tracking-wider mb-4">2. Pipeline Deployment</h2>
                    <form id="initiateForm" class="space-y-4">
                        <div class="grid grid-cols-2 gap-4">
                            <div>
                                <label class="block text-xs font-medium text-slate-400 mb-1">Crypto Amount</label>
                                <input type="number" step="any" id="cryptoAmount" value="0.045" class="w-full px-3 py-2 bg-slate-900 border border-slate-800 rounded-lg text-sm text-slate-300 focus:outline-none">
                            </div>
                            <div>
                                <label class="block text-xs font-medium text-slate-400 mb-1">Fiat Valuation ($)</label>
                                <input type="number" step="any" id="fiatAmount" value="3000.00" class="w-full px-3 py-2 bg-slate-900 border border-slate-800 rounded-lg text-sm text-slate-300 focus:outline-none">
                            </div>
                        </div>
                        <div>
                            <label class="block text-xs font-medium text-slate-400 mb-1">Target Counterparty User ID</label>
                            <input type="number" id="counterpartyId" value="2" class="w-full px-3 py-2 bg-slate-900 border border-slate-800 rounded-lg text-sm text-slate-300 focus:outline-none">
                        </div>
                        <button type="submit" class="w-full py-2.5 px-4 bg-cyan-600 hover:bg-cyan-500 text-white font-medium rounded-lg text-sm transition shadow-lg shadow-cyan-600/20 cursor-pointer">
                            Deploy Escrow Pipeline
                        </button>
                    </form>
                </section>
            </div>

            <div class="lg:col-span-2 space-y-8">
                
                <section class="bg-slate-950 border border-slate-800 rounded-xl p-6 shadow-xl flex flex-col justify-between min-h-[480px]">
                    <div>
                        <div class="flex items-center justify-between border-b border-slate-800 pb-4 mb-6">
                            <div>
                                <h2 class="text-lg font-bold tracking-tight">Active State Engine Control Room</h2>
                                <p class="text-xs text-slate-500 mt-0.5">Pipeline ID: <span id="displayTradeId" class="text-slate-400 font-mono">None Selected</span></p>
                            </div>
                            <div id="stateBadge" class="px-3 py-1 rounded-full text-xs font-mono font-bold bg-slate-900 text-slate-500 border border-slate-800">
                                OFFLINE
                            </div>
                        </div>

                        <div class="grid grid-cols-1 sm:grid-cols-3 gap-4 mb-8">
                            <div class="bg-slate-900/50 border border-slate-800/60 p-4 rounded-xl">
                                <span class="block text-xs text-slate-500 font-medium">Locked Digital Asset</span>
                                <span id="displayCrypto" class="text-xl font-bold tracking-tight text-indigo-400 mt-1 block">--</span>
                            </div>
                            <div class="bg-slate-900/50 border border-slate-800/60 p-4 rounded-xl">
                                <span class="block text-xs text-slate-500 font-medium">Expected Fiat Remittance</span>
                                <span id="displayFiat" class="text-xl font-bold tracking-tight text-emerald-400 mt-1 block">--</span>
                            </div>
                            <div class="bg-slate-900/50 border border-slate-800/60 p-4 rounded-xl relative overflow-hidden">
                                <span class="block text-xs text-slate-500 font-medium">Worker Auto-Timeout Timer</span>
                                <span id="timerClock" class="text-xl font-mono font-bold text-amber-500 mt-1 block">15:00</span>
                            </div>
                        </div>

                        <div class="bg-slate-900/40 border border-slate-800/50 rounded-xl p-6 mb-6">
                            <h3 class="text-xs font-semibold uppercase tracking-wider text-slate-400 mb-4">Execute Atomic State Modifications</h3>
                            <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                                <button id="btnConfirmPayment" disabled class="group py-3 px-4 bg-amber-600/20 hover:bg-amber-600 border border-amber-500/30 hover:border-amber-500 disabled:opacity-40 disabled:hover:bg-amber-600/20 disabled:border-amber-500/30 text-amber-300 hover:text-white rounded-xl text-sm font-medium transition cursor-not-allowed disabled:cursor-not-allowed flex items-center justify-center space-x-2">
                                    <span>Step 1: Signal Payment Confirmed</span>
                                </button>
                                <button id="btnReleaseEscrow" disabled class="group py-3 px-4 bg-emerald-600/20 hover:bg-emerald-600 border border-emerald-500/30 hover:border-emerald-500 disabled:opacity-40 disabled:hover:bg-emerald-600/20 disabled:border-emerald-500/30 text-emerald-300 hover:text-white rounded-xl text-sm font-medium transition cursor-not-allowed disabled:cursor-not-allowed flex items-center justify-center space-x-2">
                                    <span>Step 2: Atomically Release Assets</span>
                                </button>
                            </div>
                        </div>
                    </div>

                    <div>
                        <div class="flex items-center justify-between mb-2">
                            <h3 class="text-xs font-semibold text-slate-400 uppercase tracking-wider">Live System Output Terminal</h3>
                            <button onclick="document.getElementById('consoleLog').innerHTML = ''" class="text-[10px] text-slate-500 hover:text-slate-300 transition uppercase tracking-wider">Wipe Logs</button>
                        </div>
                        <div id="consoleLog" class="w-full h-36 bg-slate-950 border border-slate-800 rounded-lg p-3 font-mono text-xs overflow-y-auto space-y-1 text-slate-400">
                            <div class="text-indigo-400">[SYSTEM] State engine interface monitoring live. Setup credentials to initiate pipeline tracking...</div>
                        </div>
                    </div>
                </section>
            </div>
        </div>
    </main>

    <script>
        let currentActiveTradeId = null;
        let timerInterval = null;

        // Form Selectors
        const loginForm = document.getElementById('loginForm');
        const initiateForm = document.getElementById('initiateForm');
        const tokenInput = document.getElementById('sanctumToken');
        const authBadge = document.getElementById('authStatusBadge');
        const terminal = document.getElementById('consoleLog');

        // Dynamic Display items
        const displayTradeId = document.getElementById('displayTradeId');
        const stateBadge = document.getElementById('stateBadge');
        const displayCrypto = document.getElementById('displayCrypto');
        const displayFiat = document.getElementById('displayFiat');
        const timerClock = document.getElementById('timerClock');

        // State Buttons
        const btnConfirmPayment = document.getElementById('btnConfirmPayment');
        const btnReleaseEscrow = document.getElementById('btnReleaseEscrow');

        // Load Token persistent session
        if(localStorage.getItem('token')) {
            tokenInput.value = localStorage.getItem('token');
            updateAuthStatus(true);
        }

        tokenInput.addEventListener('input', () => {
            if(tokenInput.value.trim() !== "") {
                localStorage.setItem('token', tokenInput.value.trim());
                updateAuthStatus(true);
            } else {
                localStorage.removeItem('token');
                updateAuthStatus(false);
            }
        });

        function logToTerminal(message, type = 'info') {
            const el = document.createElement('div');
            const now = new Date().toLocaleTimeString();
            let color = 'text-slate-400';
            if (type === 'success') color = 'text-emerald-400';
            if (type === 'error') color = 'text-rose-400 font-bold';
            if (type === 'warning') color = 'text-amber-400';
            
            el.className = color;
            el.innerHTML = `[${now}] ${message}`;
            terminal.appendChild(el);
            terminal.scrollTop = terminal.scrollHeight;
        }

        function updateAuthStatus(connected) {
            if(connected) {
                authBadge.className = "inline-flex items-center px-2.5 py-1 rounded-full text-xs font-medium bg-emerald-500/10 text-emerald-400 border border-emerald-500/20";
                authBadge.innerHTML = `<span class="w-1.5 h-1.5 mr-1.5 rounded-full bg-emerald-500"></span> Authenticated via Sanctum`;
            } else {
                authBadge.className = "inline-flex items-center px-2.5 py-1 rounded-full text-xs font-medium bg-rose-500/10 text-rose-400 border border-rose-500/20";
                authBadge.innerHTML = `<span class="w-1.5 h-1.5 mr-1.5 rounded-full bg-rose-500 animate-pulse"></span> Disconnected`;
            }
        }

        function startTimer() {
            clearInterval(timerInterval);
            let time = 900; // 15 mins
            timerClock.className = "text-xl font-mono font-bold text-amber-500 mt-1 block animate-pulse";
            timerInterval = setInterval(() => {
                let mins = Math.floor(time / 60);
                let secs = time % 60;
                timerClock.textContent = `${mins.toString().padStart(2, '0')}:${secs.toString().padStart(2, '0')}`;
                if (time <= 0) {
                    clearInterval(timerInterval);
                    timerClock.className = "text-xl font-mono font-bold text-rose-500 mt-1 block";
                    logToTerminal("⚠️ Worker Background Target window threshold met. Escrow terminated automatically via state background job.", "error");
                    stateBadge.textContent = "CANCELLED / TIMEOUT";
                    stateBadge.className = "px-3 py-1 rounded-full text-xs font-mono font-bold bg-rose-950 text-rose-400 border border-rose-800";
                    disableActionButtons();
                }
                time--;
            }, 1000);
        }

        function disableActionButtons() {
            btnConfirmPayment.disabled = true;
            btnConfirmPayment.classList.add('cursor-not-allowed');
            btnReleaseEscrow.disabled = true;
            btnReleaseEscrow.classList.add('cursor-not-allowed');
        }

        // 1. Authenticate Action
        loginForm.addEventListener('submit', async (e) => {
            e.preventDefault();
            logToTerminal("Executing network challenge payload to authentication module...");
            
            try {
                const response = await fetch('/api/sanctum/token', {
                    method: 'POST',
                    headers: { 'Content-Type': 'application/json', 'Accept': 'application/json' },
                    body: JSON.stringify({
                        email: document.getElementById('email').value,
                        password: document.getElementById('password').value
                    })
                });
                const data = await response.json();
                
                if(response.ok && data.token) {
                    tokenInput.value = data.token;
                    localStorage.setItem('token', data.token);
                    updateAuthStatus(true);
                    logToTerminal("Authentication verification established! Sanctum Token synchronized.", "success");
                } else {
                    throw new Error(data.message || "Failed execution credential sequence.");
                }
            } catch (err) {
                logToTerminal(`Auth Failure: ${err.message}`, "error");
            }
        });

        // 2. Initiate Escrow Action
        initiateForm.addEventListener('submit', async (e) => {
            e.preventDefault();
            const token = tokenInput.value.trim();
            if(!token) { logToTerminal("Aborted execution: Authentication session required.", "error"); return; }
            
            logToTerminal("Broadcasting parameters to centralized database state engine...");
            
            try {
                const response = await fetch('/api/escrow/initiate', {
                    method: 'POST',
                    headers: {
                        'Content-Type': 'application/json',
                        'Accept': 'application/json',
                        'Authorization': `Bearer ${token}`
                    },
                    body: JSON.stringify({
                        crypto_amount: document.getElementById('cryptoAmount').value,
                        fiat_amount: document.getElementById('fiatAmount').value,
                        counterparty_id: document.getElementById('counterpartyId').value
                    })
                });
                const data = await response.json();
                
                if(response.ok) {
                    // Update state variables dynamically
                    currentActiveTradeId = data.trade?.id || data.id || 1;
                    displayTradeId.textContent = `#${currentActiveTradeId}`;
                    displayCrypto.textContent = `${document.getElementById('cryptoAmount').value} ASSET`;
                    displayFiat.textContent = `$${document.getElementById('fiatAmount').value}`;
                    
                    stateBadge.textContent = "PENDING / FUNDED";
                    stateBadge.className = "px-3 py-1 rounded-full text-xs font-mono font-bold bg-amber-950 text-amber-400 border border-amber-800 glow-amber";
                    
                    // Toggle Controls
                    btnConfirmPayment.disabled = false;
                    btnConfirmPayment.classList.remove('cursor-not-allowed');
                    btnReleaseEscrow.disabled = true;
                    
                    logToTerminal(`Escrow initiated successfully! Transaction record indexed at entry #${currentActiveTradeId}`, "success");
                    startTimer();
                } else {
                    throw new Error(data.message || "State engine rejected allocation format parameters.");
                }
            } catch (err) {
                logToTerminal(`Allocation Error: ${err.message}`, "error");
            }
        });

        // 3. Confirm Payment Action
        btnConfirmPayment.addEventListener('click', async () => {
            const token = tokenInput.value.trim();
            if(!currentActiveTradeId) return;
            
            logToTerminal(`Broadcasting transaction payment validation signature for payload #${currentActiveTradeId}...`);
            
            try {
                const response = await fetch(`/api/escrow/${currentActiveTradeId}/confirm-payment`, {
                    method: 'POST',
                    headers: {
                        'Content-Type': 'application/json',
                        'Accept': 'application/json',
                        'Authorization': `Bearer ${token}`
                    }
                });
                const data = await response.json();
                
                if(response.ok) {
                    stateBadge.textContent = "PAYMENT CONFIRMED";
                    stateBadge.className = "px-3 py-1 rounded-full text-xs font-mono font-bold bg-indigo-950 text-indigo-400 border border-indigo-800";
                    
                    btnConfirmPayment.disabled = true;
                    btnConfirmPayment.classList.add('cursor-not-allowed');
                    btnReleaseEscrow.disabled = false;
                    btnReleaseEscrow.classList.remove('cursor-not-allowed');
                    
                    logToTerminal("Payment confirmation validated on-ledger! Awaiting multi-party asset release state sequence.", "warning");
                } else {
                    throw new Error(data.message || "State engine transaction mutation rejected.");
                }
            } catch (err) {
                logToTerminal(`Mutation Failure: ${err.message}`, "error");
            }
        });

        // 4. Release Escrow Action
        btnReleaseEscrow.addEventListener('click', async () => {
            const token = tokenInput.value.trim();
            if(!currentActiveTradeId) return;
            
            logToTerminal(`Executing final atomic asset ledger swap authorization for trade #${currentActiveTradeId}...`);
            
            try {
                const response = await fetch(`/api/escrow/${currentActiveTradeId}/release`, {
                    method: 'POST',
                    headers: {
                        'Content-Type': 'application/json',
                        'Accept': 'application/json',
                        'Authorization': `Bearer ${token}`
                    }
                });
                const data = await response.json();
                
                if(response.ok) {
                    clearInterval(timerInterval);
                    timerClock.className = "text-xl font-mono font-bold text-emerald-500 mt-1 block";
                    stateBadge.textContent = "RELEASED / COMPLETE";
                    stateBadge.className = "px-3 py-1 rounded-full text-xs font-mono font-bold bg-emerald-950 text-emerald-400 border border-emerald-800 glow-green";
                    
                    disableActionButtons();
                    logToTerminal("Atomic state operation complete! Locked assets safely routed and transferred into counterparty ledger balance.", "success");
                } else {
                    throw new Error(data.message || "Atomic settlement signature assertion rejected.");
                }
            } catch (err) {
                logToTerminal(`Settlement Error: ${err.message}`, "error");
            }
        });
    </script>
</body>
</html>
