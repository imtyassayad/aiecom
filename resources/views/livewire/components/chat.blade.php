<div class="voice-panel" x-data="{ mode: 'text', typing: false }">
    <!-- Header -->
    <div class="panel-header">
        <h2>
            <i class="fas fa-robot"></i> {{ $title }}
        </h2>
        
        <div style="display: flex; align-items: center; gap: 12px;">
            <!-- Clear History Button -->
            <button wire:click="clearHistory" class="clear-history-btn" title="Clear chat history">
                <i class="fas fa-trash-alt"></i>
            </button>
            
            <!-- Toggle Switch -->
            <div class="mode-toggle">
                <button 
                    @click="mode = 'text'" 
                    :class="mode === 'text' ? 'active' : ''"
                    class="toggle-btn">
                    <i class="fas fa-comment-alt"></i>
                    <span>TEXT</span>
                </button>
                <button 
                    @click="mode = 'voice'" 
                    :class="mode === 'voice' ? 'active' : ''"
                    class="toggle-btn">
                    <i class="fas fa-microphone"></i>
                    <span>VOICE</span>
                </button>
            </div>
        </div>
    </div>

    <!-- Text Chat Screen -->
    <div x-show="mode === 'text'" class="chat-container">
        <!-- Chat Messages -->
        <div class="chat-log" id="chatLog">
            @if(count($response) > 0)
                @foreach ($response as $index => $message)
                    <div class="message @if($message['role'] == 'User') user-message @else ai-message @endif">
                        <div class="message-avatar">
                            @if($message['role'] == 'User')
                                <i class="fas fa-user"></i>
                            @else
                                <i class="fas fa-robot"></i>
                            @endif
                        </div>
                        <div class="message-content">
                            <p>{!! nl2br(e($message['message'])) !!}</p>
                            
                            @if(isset($message['hasVisual']) && $message['hasVisual'] && $loop->last)
                                <button wire:click="pinVisual" class="pin-button">
                                    <i class="fas fa-thumbtack"></i> Pin to Dashboard
                                </button>
                            @endif
                        </div>
                    </div>
                @endforeach
            @else
                <div class="message ai-message">
                    <div class="message-avatar">
                        <i class="fas fa-robot"></i>
                    </div>
                    <div class="message-content">
                        <p>Hello! I'm your {{ $title }}. Ask me to show charts, tables, or specific data:</p>
                        <ul class="suggestion-chips">
                            <li wire:click="suggestMessage('Show revenue chart')">Show revenue chart</li>
                            <li wire:click="suggestMessage('Show top selling products')">Top products</li>
                            <li wire:click="suggestMessage('Show recent orders table')">Recent orders</li>
                        </ul>
                    </div>
                </div>
            @endif

            <!-- Typing Indicator -->
            <div x-show="typing" class="message ai-message typing-indicator" style="display: none;">
                <div class="message-avatar">
                    <i class="fas fa-robot"></i>
                </div>
                <div class="typing-dots">
                    <span class="dot"></span>
                    <span class="dot"></span>
                    <span class="dot"></span>
                </div>
            </div>

        </div>

        <!-- Input Area -->
        <div class="chat-input-wrapper">
            <form wire:submit.prevent="sendMessage" class="chat-input-form" x-on:submit="typing = true">
                <div class="input-glow-wrapper">
                    <input type="text" 
                           wire:model="message" 
                           placeholder="Ask me anything about your data..." 
                           class="styled-input"
                           x-on:keydown.enter="typing = true" />
                    
                    <button type="submit" class="styled-send-btn">
                        <i class="fas fa-paper-plane"></i>
                    </button>
                </div>
            </form>
        </div>
        
    </div>

    <!-- Voice Screen -->
    <div x-show="mode === 'voice'" class="flex-1 flex flex-col items-center justify-center" style="display: none;">
        <!-- Voice Orb -->
        <div class="voice-orb-container" id="voiceOrbContainer">
            <div class="voice-orb" id="voiceOrb">
                <div class="orb-inner">
                    <div class="orb-core"></div>
                    <div class="orb-ring ring-1"></div>
                    <div class="orb-ring ring-2"></div>
                    <div class="orb-ring ring-3"></div>
                </div>
                <i class="fas fa-microphone-alt"></i>
            </div>
            <p class="voice-status" id="voiceStatus">Click to speak</p>
        </div>
    </div>

    <script>
        (function() {
            // Helper to reset typing indicator
            const resetTyping = () => {
                // Try multiple ways to reset the typing indicator
                const chatComponent = document.querySelector('.voice-panel');
                if (chatComponent && window.Alpine) {
                    const alpineData = Alpine.$data(chatComponent);
                    if (alpineData) {
                        alpineData.typing = false;
                    }
                }
            };

            // Listen for Livewire response to stop typing
            document.addEventListener('livewire:initialized', () => {
                Livewire.on('livewire:update', () => {
                    // Reset typing after any Livewire update
                    setTimeout(resetTyping, 100);
                });
                
                // Listen for navigation event
                Livewire.on('navigate-to-insights', () => {
                    console.log('Navigating to AI insights page...');
                    setTimeout(() => {
                        if (typeof Livewire.navigate === 'function') {
                            Livewire.navigate('/ai-insights');
                        } else {
                            window.location.href = '/ai-insights';
                        }
                    }, 500);
                });
                
                // Listen for audio playback event
                Livewire.on('play-audio', ({ audio }) => {
                    console.log('Playing audio response...');
                    try {
                        const audioObj = new Audio('data:audio/mpeg;base64,' + audio);
                        audioObj.play().catch(e => console.error('Audio playback failed:', e));
                    } catch (e) {
                        console.error('Error creating audio object:', e);
                    }
                });
            });

            // Also listen to the older hook format for compatibility
            if (typeof Livewire !== 'undefined') {
                Livewire.hook('message.processed', (message, component) => {
                    resetTyping();
                });
                
                Livewire.hook('commit', ({ component, commit, respond }) => {
                    resetTyping();
                });
            }

            // Voice Logic
            const voiceOrb = document.getElementById('voiceOrb');
            const voiceStatus = document.getElementById('voiceStatus');
            let recognition;

            if (voiceOrb && 'webkitSpeechRecognition' in window) {
                recognition = new webkitSpeechRecognition();
                recognition.continuous = false;
                recognition.interimResults = false;
                recognition.lang = 'en-US';

                recognition.onstart = function() {
                    voiceOrb.classList.add('listening');
                    if (voiceStatus) voiceStatus.textContent = "Listening...";
                };

                recognition.onend = function() {
                    voiceOrb.classList.remove('listening');
                    if (voiceStatus) voiceStatus.textContent = "Processing...";
                };

                recognition.onresult = function(event) {
                    const transcript = event.results[0][0].transcript;
                    @this.set('message', transcript);
                    
                    // Show typing indicator
                    const chatComponent = document.querySelector('.voice-panel');
                    if (chatComponent && window.Alpine) {
                        const alpineData = Alpine.$data(chatComponent);
                        if (alpineData) alpineData.typing = true;
                    }
                    
                    @this.call('sendMessage');
                    if (voiceStatus) voiceStatus.textContent = "Ready";
                };

                voiceOrb.addEventListener('click', () => {
                    recognition.start();
                });
            }
            
            // Auto-scroll
            const chatLog = document.getElementById('chatLog');
            if (chatLog) {
                const observer = new MutationObserver(() => {
                    chatLog.scrollTop = chatLog.scrollHeight;
                    // Also reset typing when new messages appear
                    resetTyping();
                });
                observer.observe(chatLog, { childList: true, subtree: true });
            }
        })();
    </script>
    
    <style>
        /* User Message Styles */
        .message.user-message {
            flex-direction: row-reverse;
        }
        
        .message.user-message .message-avatar {
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
        }
        
        .message.user-message .message-content {
            background: linear-gradient(135deg, #6366f1 0%, #8b5cf6 100%);
            color: white;
            border-bottom-right-radius: 4px;
            border-bottom-left-radius: 12px;
            box-shadow: 0 4px 16px rgba(99, 102, 241, 0.3);
        }
        
        /* Pin to Dashboard Button */
        .pin-button {
            display: flex;
            align-items: center;
            justify-content: center;
            gap: 8px;
            margin-top: 12px;
            padding: 10px 18px;
            background: linear-gradient(135deg, #6366f1 0%, #8b5cf6 100%);
            border: none;
            border-radius: 8px;
            color: white;
            font-size: 11px;
            font-weight: 700;
            text-transform: uppercase;
            letter-spacing: 0.5px;
            cursor: pointer;
            transition: all 0.3s ease;
            width: 100%;
            box-shadow: 0 4px 12px rgba(99, 102, 241, 0.25);
        }
        
        .pin-button:hover {
            background: linear-gradient(135deg, #4f46e5 0%, #7c3aed 100%);
            transform: translateY(-2px);
            box-shadow: 0 6px 16px rgba(99, 102, 241, 0.35);
        }
        
        .pin-button:active {
            transform: translateY(0);
        }
        
        /* Typing Indicator */
        .typing-indicator {
            opacity: 0.7;
        }
        
        .typing-dots {
            display: flex;
            align-items: center;
            gap: 6px;
            padding: 12px 20px;
            background: rgba(255, 255, 255, 0.05);
            border-radius: 12px;
        }
        
        .typing-dots .dot {
            width: 8px;
            height: 8px;
            background: var(--text-muted);
            border-radius: 50%;
            animation: typing 1.4s infinite;
        }
        
        .typing-dots .dot:nth-child(1) {
            animation-delay: 0s;
        }
        
        .typing-dots .dot:nth-child(2) {
            animation-delay: 0.2s;
        }
        
        .typing-dots .dot:nth-child(3) {
            animation-delay: 0.4s;
        }
        
        @keyframes typing {
            0%, 60%, 100% {
                transform: translateY(0);
                opacity: 0.4;
            }
            30% {
                transform: translateY(-10px);
                opacity: 1;
            }
        }
        
        /* Chat Input Wrapper */
        .chat-input-wrapper {
            margin-top: auto;
            padding-top: 16px;
            border-top: 1px solid rgba(255, 255, 255, 0.1);
        }
        
        .chat-input-form {
            position: relative;
        }
        
        /* Input Glow Effect */
        .input-glow-wrapper {
            position: relative;
            display: flex;
            gap: 8px;
            align-items: center;
            padding: 6px;
            background: rgba(0, 0, 0, 0.2);
            border: 1px solid rgba(255, 255, 255, 0.1);
            border-radius: 16px;
            transition: all 0.3s ease;
        }
        
        .input-glow-wrapper:focus-within {
            background: rgba(0, 0, 0, 0.4);
            border-color: rgba(99, 102, 241, 0.5);
            box-shadow: 0 0 0 3px rgba(99, 102, 241, 0.1), 
                        0 0 20px rgba(99, 102, 241, 0.2);
        }
        
        /* Styled Input */
        .styled-input {
            flex: 1;
            padding: 12px 16px;
            background: transparent;
            border: none;
            color: var(--text-primary);
            font-size: 14px;
            outline: none;
        }
        
        .styled-input::placeholder {
            color: var(--text-muted);
        }
        
        /* Styled Send Button */
        .styled-send-btn {
            width: 44px;
            height: 44px;
            background: linear-gradient(135deg, #6366f1 0%, #8b5cf6 100%);
            border: none;
            border-radius: 12px;
            color: white;
            cursor: pointer;
            display: flex;
            align-items: center;
            justify-content: center;
            transition: all 0.3s ease;
            box-shadow: 0 4px 12px rgba(99, 102, 241, 0.3);
        }
        
        .styled-send-btn:hover {
            transform: translateY(-3px) scale(1.05);
            box-shadow: 0 8px 20px rgba(99, 102, 241, 0.5);
            background: linear-gradient(135deg, #7c3aed 0%, #a855f7 100%);
        }
        
        .styled-send-btn:active {
            transform: translateY(-1px) scale(1.02);
        }
        
        .styled-send-btn i {
            font-size: 14px;
        }
        
        
        /* Clear History Button */
        .clear-history-btn {
            width: 36px;
            height: 36px;
            display: flex;
            align-items: center;
            justify-content: center;
            background: rgba(239, 68, 68, 0.1);
            border: 1px solid rgba(239, 68, 68, 0.2);
            border-radius: 8px;
            color: #ef4444;
            cursor: pointer;
            transition: all 0.3s ease;
            font-size: 13px;
        }
        
        .clear-history-btn:hover {
            background: rgba(239, 68, 68, 0.2);
            border-color: rgba(239, 68, 68, 0.4);
            transform: translateY(-2px);
            box-shadow: 0 4px 12px rgba(239, 68, 68, 0.2);
        }
        
        .clear-history-btn:active {
            transform: translateY(0);
        }
        
        /* Mode Toggle Buttons */
        .mode-toggle {
            display: flex;
            gap: 4px;
            padding: 4px;
            background: rgba(255, 255, 255, 0.05);
            border: 1px solid rgba(255, 255, 255, 0.1);
            border-radius: 10px;
        }
        
        .toggle-btn {
            display: flex;
            align-items: center;
            gap: 6px;
            padding: 8px 14px;
            background: transparent;
            border: none;
            border-radius: 8px;
            color: var(--text-muted);
            font-size: 11px;
            font-weight: 700;
            letter-spacing: 0.5px;
            cursor: pointer;
            transition: all 0.3s ease;
            position: relative;
            overflow: hidden;
        }
        
        .toggle-btn::before {
            content: '';
            position: absolute;
            top: 0;
            left: 0;
            right: 0;
            bottom: 0;
            background: linear-gradient(135deg, #6366f1 0%, #8b5cf6 100%);
            opacity: 0;
            transition: opacity 0.3s ease;
            z-index: -1;
        }
        
        .toggle-btn:hover {
            color: white;
            transform: translateY(-1px);
        }
        
        .toggle-btn.active {
            color: white;
            background: linear-gradient(135deg, #6366f1 0%, #8b5cf6 100%);
            box-shadow: 0 4px 12px rgba(99, 102, 241, 0.4);
        }
        
        .toggle-btn i {
            font-size: 12px;
        }
        
        .toggle-btn span {
            font-size: 10px;
        }
        
        /* Listening State */
        .listening .orb-core {
            background: linear-gradient(135deg, #ef4444 0%, #dc2626 100%);
            animation: pulse-red 1s infinite;
        }
        
        @keyframes pulse-red {
            0%, 100% {
                transform: translate(-50%, -50%) scale(1);
                box-shadow: 0 0 40px rgba(239, 68, 68, 0.5);
            }
            50% {
                transform: translate(-50%, -50%) scale(1.1);
                box-shadow: 0 0 60px rgba(239, 68, 68, 0.8);
            }
        }
    </style>
</div>