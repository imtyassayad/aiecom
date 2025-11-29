// ===================================
// ECOMVOICE ANALYTICS DASHBOARD
// Modern JavaScript with Chart.js
// ===================================

window.DashboardCharts = {};

document.addEventListener('DOMContentLoaded', () => {
  initializeCharts();
  initializeVoiceAssistant();
  initializeQuickActions();
  initializeSparklines();
});

// ===== CHART INITIALIZATION =====
function initializeCharts() {
  const chartDefaults = {
    responsive: true,
    maintainAspectRatio: false,
    plugins: {
      legend: {
        display: false
      },
      tooltip: {
        backgroundColor: 'rgba(15, 20, 53, 0.95)',
        titleColor: '#ffffff',
        bodyColor: '#a0aec0',
        borderColor: 'rgba(99, 102, 241, 0.3)',
        borderWidth: 1,
        padding: 12,
        displayColors: true,
        callbacks: {
          label: function(context) {
            let label = context.dataset.label || '';
            if (label) {
              label += ': ';
            }
            if (context.parsed.y !== null) {
              label += new Intl.NumberFormat('en-US', { 
                style: 'currency', 
                currency: 'USD',
                minimumFractionDigits: 0
              }).format(context.parsed.y);
            }
            return label;
          }
        }
      }
    }
  };

  // Sales Line Chart
  const salesCtx = document.getElementById('salesChart').getContext('2d');
  const salesGradient = salesCtx.createLinearGradient(0, 0, 0, 300);
  salesGradient.addColorStop(0, 'rgba(99, 102, 241, 0.3)');
  salesGradient.addColorStop(1, 'rgba(99, 102, 241, 0)');

  window.DashboardCharts.sales = new Chart(salesCtx, {
    type: 'line',
    data: {
      labels: ['January', 'February', 'March', 'April', 'May', 'June'],
      datasets: [{
        label: 'Revenue',
        data: [12000, 19000, 15000, 25000, 22000, 30000],
        borderColor: '#6366f1',
        backgroundColor: salesGradient,
        borderWidth: 3,
        tension: 0.4,
        fill: true,
        pointRadius: 6,
        pointHoverRadius: 8,
        pointBackgroundColor: '#6366f1',
        pointBorderColor: '#ffffff',
        pointBorderWidth: 2,
        pointHoverBackgroundColor: '#ffffff',
        pointHoverBorderColor: '#6366f1',
        pointHoverBorderWidth: 3
      }]
    },
    options: {
      ...chartDefaults,
      scales: {
        y: {
          beginAtZero: true,
          grid: {
            color: 'rgba(255, 255, 255, 0.05)',
            drawBorder: false
          },
          ticks: {
            color: '#6b7280',
            callback: function(value) {
              return '$' + (value / 1000) + 'k';
            }
          }
        },
        x: {
          grid: {
            display: false,
            drawBorder: false
          },
          ticks: {
            color: '#6b7280'
          }
        }
      },
      interaction: {
        intersect: false,
        mode: 'index'
      }
    }
  });

  // Category Bar Chart
  const categoryCtx = document.getElementById('categoryChart').getContext('2d');
  
  window.DashboardCharts.category = new Chart(categoryCtx, {
    type: 'bar',
    data: {
      labels: ['Electronics', 'Fashion', 'Home & Living', 'Beauty & Health'],
      datasets: [{
        label: 'Sales',
        data: [45000, 32000, 28000, 15000],
        backgroundColor: [
          'rgba(59, 130, 246, 0.8)',
          'rgba(16, 185, 129, 0.8)',
          'rgba(139, 92, 246, 0.8)',
          'rgba(245, 158, 11, 0.8)'
        ],
        borderColor: [
          'rgba(59, 130, 246, 1)',
          'rgba(16, 185, 129, 1)',
          'rgba(139, 92, 246, 1)',
          'rgba(245, 158, 11, 1)'
        ],
        borderWidth: 2,
        borderRadius: 8,
        borderSkipped: false
      }]
    },
    options: {
      ...chartDefaults,
      scales: {
        y: {
          beginAtZero: true,
          grid: {
            color: 'rgba(255, 255, 255, 0.05)',
            drawBorder: false
          },
          ticks: {
            color: '#6b7280',
            callback: function(value) {
              return '$' + (value / 1000) + 'k';
            }
          }
        },
        x: {
          grid: {
            display: false,
            drawBorder: false
          },
          ticks: {
            color: '#6b7280'
          }
        }
      }
    }
  });
}

// ===== SPARKLINE CHARTS =====
function initializeSparklines() {
  const sparklineConfig = {
    type: 'line',
    options: {
      responsive: true,
      maintainAspectRatio: false,
      plugins: {
        legend: { display: false },
        tooltip: { enabled: false }
      },
      scales: {
        x: { display: false },
        y: { display: false }
      },
      elements: {
        line: {
          borderWidth: 2,
          tension: 0.4
        },
        point: {
          radius: 0
        }
      }
    }
  };

  // Sparkline 1 - Revenue
  new Chart(document.getElementById('sparkline1').getContext('2d'), {
    ...sparklineConfig,
    data: {
      labels: ['1', '2', '3', '4', '5', '6', '7'],
      datasets: [{
        data: [30, 40, 35, 50, 49, 60, 70],
        borderColor: 'rgba(59, 130, 246, 0.5)',
        backgroundColor: 'rgba(59, 130, 246, 0.1)',
        fill: true
      }]
    }
  });

  // Sparkline 2 - Orders
  new Chart(document.getElementById('sparkline2').getContext('2d'), {
    ...sparklineConfig,
    data: {
      labels: ['1', '2', '3', '4', '5', '6', '7'],
      datasets: [{
        data: [20, 30, 25, 40, 35, 45, 50],
        borderColor: 'rgba(16, 185, 129, 0.5)',
        backgroundColor: 'rgba(16, 185, 129, 0.1)',
        fill: true
      }]
    }
  });

  // Sparkline 3 - Conversion
  new Chart(document.getElementById('sparkline3').getContext('2d'), {
    ...sparklineConfig,
    data: {
      labels: ['1', '2', '3', '4', '5', '6', '7'],
      datasets: [{
        data: [50, 45, 40, 38, 35, 33, 32],
        borderColor: 'rgba(245, 158, 11, 0.5)',
        backgroundColor: 'rgba(245, 158, 11, 0.1)',
        fill: true
      }]
    }
  });

  // Sparkline 4 - AOV
  new Chart(document.getElementById('sparkline4').getContext('2d'), {
    ...sparklineConfig,
    data: {
      labels: ['1', '2', '3', '4', '5', '6', '7'],
      datasets: [{
        data: [40, 42, 38, 45, 48, 52, 55],
        borderColor: 'rgba(139, 92, 246, 0.5)',
        backgroundColor: 'rgba(139, 92, 246, 0.1)',
        fill: true
      }]
    }
  });
}

// ===== VOICE ASSISTANT =====
function initializeVoiceAssistant() {
  const voiceBtn = document.getElementById('voiceBtn');
  const voiceOrb = document.getElementById('voiceOrb');
  const voiceStatus = document.getElementById('voiceStatus');
  const chatLog = document.getElementById('chatLog');

  let isListening = false;
  let recognition = null;

  // Check for Web Speech API support
  if ('webkitSpeechRecognition' in window || 'SpeechRecognition' in window) {
    const SpeechRecognition = window.SpeechRecognition || window.webkitSpeechRecognition;
    recognition = new SpeechRecognition();
    recognition.continuous = false;
    recognition.interimResults = false;
    recognition.lang = 'en-US';

    recognition.onstart = () => {
      isListening = true;
      voiceBtn.classList.add('listening');
      voiceBtn.innerHTML = '<span class="btn-icon"><i class="fas fa-stop"></i></span><span class="btn-text">Listening...</span>';
      voiceStatus.textContent = 'Listening to your command...';
      voiceOrb.style.animation = 'none';
      setTimeout(() => {
        voiceOrb.style.animation = 'voicePulse 0.6s ease-in-out infinite';
      }, 10);
    };

    recognition.onresult = (event) => {
      const transcript = event.results[0][0].transcript;
      addUserMessage(transcript);
      processVoiceCommand(transcript);
    };

    recognition.onerror = (event) => {
      console.error('Speech recognition error:', event.error);
      voiceStatus.textContent = 'Error: ' + event.error;
      resetVoiceButton();
    };

    recognition.onend = () => {
      resetVoiceButton();
    };
  }

  // Voice button event listeners
  voiceBtn.addEventListener('mousedown', startListening);
  voiceBtn.addEventListener('mouseup', stopListening);
  voiceBtn.addEventListener('mouseleave', stopListening);
  voiceBtn.addEventListener('touchstart', startListening);
  voiceBtn.addEventListener('touchend', stopListening);

  function startListening(e) {
    e.preventDefault();
    if (recognition && !isListening) {
      recognition.start();
    } else {
      // Demo mode if no speech recognition
      isListening = true;
      voiceBtn.classList.add('listening');
      voiceBtn.innerHTML = '<span class="btn-icon"><i class="fas fa-stop"></i></span><span class="btn-text">Listening...</span>';
      voiceStatus.textContent = 'Demo mode: Release to simulate command';
    }
  }

  function stopListening(e) {
    e.preventDefault();
    if (recognition && isListening) {
      recognition.stop();
    } else if (isListening) {
      // Demo mode - simulate response
      setTimeout(() => {
        addUserMessage('Show me top products');
        processVoiceCommand('Show me top products');
        resetVoiceButton();
      }, 500);
    }
  }

  function resetVoiceButton() {
    isListening = false;
    voiceBtn.classList.remove('listening');
    voiceBtn.innerHTML = '<span class="btn-icon"><i class="fas fa-microphone"></i></span><span class="btn-text">Hold to Speak</span>';
    voiceStatus.textContent = 'Ready to assist';
    voiceOrb.style.animation = 'pulse 2s ease-in-out infinite';
  }

  function addUserMessage(text) {
    const messageDiv = document.createElement('div');
    messageDiv.className = 'message user';
    messageDiv.innerHTML = `
      <div class="message-avatar" style="background: linear-gradient(135deg, #3b82f6 0%, #2563eb 100%);">
        <i class="fas fa-user"></i>
      </div>
      <div class="message-content">
        <p>${text}</p>
      </div>
    `;
    chatLog.appendChild(messageDiv);
    chatLog.scrollTop = chatLog.scrollHeight;
  }

  function addAIMessage(text) {
    const messageDiv = document.createElement('div');
    messageDiv.className = 'message ai';
    messageDiv.innerHTML = `
      <div class="message-avatar">
        <i class="fas fa-robot"></i>
      </div>
      <div class="message-content">
        <p>${text}</p>
      </div>
    `;
    chatLog.appendChild(messageDiv);
    chatLog.scrollTop = chatLog.scrollHeight;

    // Text-to-speech response
    if ('speechSynthesis' in window) {
      const utterance = new SpeechSynthesisUtterance(text);
      utterance.rate = 1.1;
      utterance.pitch = 1;
      window.speechSynthesis.speak(utterance);
    }
  }

  function processVoiceCommand(command) {
    const lowerCommand = command.toLowerCase();
    
    setTimeout(() => {
      if (lowerCommand.includes('revenue') || lowerCommand.includes('sales')) {
        addAIMessage('Your total revenue for this month is $45,231, which is up 12.5% compared to last month. Great performance! 📈');
      } else if (lowerCommand.includes('order')) {
        addAIMessage('You have 1,423 total orders this month, showing an 8.1% increase. Your order processing is running smoothly! 📦');
      } else if (lowerCommand.includes('product') || lowerCommand.includes('top')) {
        addAIMessage('Your top products are: MacBook Pro 16" ($2,499), Sony WH-1000XM5 ($399), and iPad Air ($749). Electronics are leading! 💻');
      } else if (lowerCommand.includes('customer')) {
        addAIMessage('You have served over 850 customers this month. Customer satisfaction rate is at 94%. Keep up the excellent service! 😊');
      } else if (lowerCommand.includes('conversion')) {
        addAIMessage('Your conversion rate is currently 3.24%, which is slightly down by 0.4%. Consider optimizing your product pages for better results. 📊');
      } else {
        addAIMessage(`I heard "${command}". I can help you with revenue, orders, products, customers, and conversion data. What would you like to know? 🤔`);
      }
    }, 800);
  }
}

// ===== QUICK ACTIONS =====
function initializeQuickActions() {
  const actionButtons = document.querySelectorAll('.action-btn');
  const chatLog = document.getElementById('chatLog');

  actionButtons.forEach(btn => {
    btn.addEventListener('click', () => {
      const action = btn.getAttribute('data-action');
      
      // Visual feedback
      btn.style.transform = 'scale(0.95)';
      setTimeout(() => {
        btn.style.transform = '';
      }, 150);

      // Add AI response
      setTimeout(() => {
        const messageDiv = document.createElement('div');
        messageDiv.className = 'message ai';
        
        let response = '';
        switch(action) {
          case 'revenue':
            response = 'Your total revenue is $45,231 this month, up 12.5% from last month! 💰';
            break;
          case 'orders':
            response = 'You have 1,423 orders this month, with an average of 47 orders per day! 📦';
            break;
          case 'products':
            response = 'Your top-selling product is MacBook Pro 16" with 156 units sold this month! 🏆';
            break;
          case 'customers':
            response = 'You have 850 active customers with a 94% satisfaction rate! 😊';
            break;
        }

        messageDiv.innerHTML = `
          <div class="message-avatar">
            <i class="fas fa-robot"></i>
          </div>
          <div class="message-content">
            <p>${response}</p>
          </div>
        `;
        
        chatLog.appendChild(messageDiv);
        chatLog.scrollTop = chatLog.scrollHeight;
      }, 300);
    });
  });
}

// ===== ADDITIONAL INTERACTIVITY =====

// Animate KPI cards on scroll
const observerOptions = {
  threshold: 0.1,
  rootMargin: '0px 0px -50px 0px'
};

const observer = new IntersectionObserver((entries) => {
  entries.forEach(entry => {
    if (entry.isIntersecting) {
      entry.target.style.opacity = '0';
      entry.target.style.transform = 'translateY(20px)';
      
      setTimeout(() => {
        entry.target.style.transition = 'all 0.6s ease-out';
        entry.target.style.opacity = '1';
        entry.target.style.transform = 'translateY(0)';
      }, 100);
      
      observer.unobserve(entry.target);
    }
  });
}, observerOptions);

document.querySelectorAll('.kpi-card, .chart-card, .table-card').forEach(el => {
  observer.observe(el);
});

// Table row click handler
document.querySelectorAll('.data-table tbody tr').forEach(row => {
  row.addEventListener('click', (e) => {
    if (!e.target.closest('button')) {
      row.style.background = 'rgba(99, 102, 241, 0.1)';
      setTimeout(() => {
        row.style.background = '';
      }, 300);
    }
  });
});

// Chart period buttons
document.querySelectorAll('.chart-btn').forEach(btn => {
  btn.addEventListener('click', function() {
    this.parentElement.querySelectorAll('.chart-btn').forEach(b => {
      b.classList.remove('active');
    });
    this.classList.add('active');
  });
});

// Notification bell animation
const notificationBtn = document.querySelector('.notification-btn');
if (notificationBtn) {
  setInterval(() => {
    notificationBtn.querySelector('i').style.animation = 'none';
    setTimeout(() => {
      notificationBtn.querySelector('i').style.animation = 'swing 0.5s ease-in-out';
    }, 10);
  }, 10000);
}

// Add swing animation for notification
const style = document.createElement('style');
style.textContent = `
  @keyframes swing {
    0%, 100% { transform: rotate(0deg); }
    25% { transform: rotate(15deg); }
    75% { transform: rotate(-15deg); }
  }
  
  @keyframes voicePulse {
    0%, 100% {
      transform: scale(1);
      box-shadow: 0 0 0 0 rgba(239, 68, 68, 0.7);
    }
    50% {
      transform: scale(1.05);
      box-shadow: 0 0 0 10px rgba(239, 68, 68, 0);
    }
  }
`;
document.head.appendChild(style);

console.log('✨ EcomVoice Analytics Dashboard Initialized');

// ===== GLOBAL UPDATE FUNCTIONS =====
window.updateDashboardCharts = function(chartData) {
  console.log('Updating charts with:', chartData);
  let chart;
  
  // Determine which chart to update
  if (chartData.type === 'line' || chartData.type === 'area') {
    chart = window.DashboardCharts.sales;
    // Update title if possible (not easily accessible in this structure, but we can update label)
    if (chart.data.datasets[0]) {
        chart.data.datasets[0].label = 'Data';
    }
  } else if (chartData.type === 'bar' || chartData.type === 'doughnut' || chartData.type === 'pie') {
    chart = window.DashboardCharts.category;
  } else {
    chart = window.DashboardCharts.sales;
  }
  
  if (chart) {
    // Update chart type if changed
    if (chart.config.type !== chartData.type) {
        chart.config.type = chartData.type;
    }

    // Update data
    chart.data.labels = chartData.labels;
    
    // Handle datasets - assuming single dataset for now as per Service
    if (chart.data.datasets.length > 0) {
        chart.data.datasets[0].data = chartData.data;
        
        // Update colors if switching to doughnut/pie
        if (chartData.type === 'doughnut' || chartData.type === 'pie') {
            chart.data.datasets[0].backgroundColor = [
              'rgba(59, 130, 246, 0.8)',
              'rgba(16, 185, 129, 0.8)',
              'rgba(139, 92, 246, 0.8)',
              'rgba(245, 158, 11, 0.8)',
              'rgba(239, 68, 68, 0.8)'
            ];
            chart.data.datasets[0].borderColor = '#ffffff';
            chart.options.scales = { x: { display: false }, y: { display: false } };
        } else {
             // Reset to default colors/scales if switching back
             // This is a bit complex, might be better to just update data if type matches
             // For now, let's just update data
        }
    } else {
        chart.data.datasets = [{
            label: 'Data',
            data: chartData.data,
            backgroundColor: 'rgba(99, 102, 241, 0.5)',
            borderColor: '#6366f1',
            borderWidth: 2
        }];
    }
    
    chart.update();
  }
};

window.updateDashboardTable = function(tableData) {
  console.log('Updating table with:', tableData);
  const tbody = document.querySelector('.data-table tbody');
  if (!tbody) return;
  
  tbody.innerHTML = '';
  
  tableData.forEach(row => {
    const tr = document.createElement('tr');
    tr.innerHTML = `
      <td><span class="order-id">#${row.id || 'N/A'}</span></td>
      <td>
        <div class="customer-cell">
          <div class="w-8 h-8 rounded-full bg-gray-200 flex items-center justify-center text-xs font-bold text-gray-600 mr-2">
            ${(row.customer || 'U').charAt(0)}
          </div>
          <span>${row.customer || 'Unknown'}</span>
        </div>
      </td>
      <td>${row.product || 'Product'}</td>
      <td>${row.date || 'Today'}</td>
      <td><span class="amount">${row.amount || '$0.00'}</span></td>
      <td><span class="status-badge ${row.status ? row.status.toLowerCase() : 'pending'}">${row.status || 'Pending'}</span></td>
      <td>
        <button class="action-icon-btn"><i class="fas fa-eye"></i></button>
      </td>
    `;
    tbody.appendChild(tr);
  });
  
  // Update count
  const info = document.querySelector('.table-info');
  if (info) {
    info.textContent = `Showing 1-${tableData.length} of ${tableData.length} orders`;
  }
};
