<?php
use function  livewire\volt\{state, layout};

layout('components.layouts.app', ['title' => 'Welcome']);

?>
<div>
    <!-- Welcome Section -->
      <div class="welcome-section">
        <div class="welcome-text">
          <h1>Welcome back, John! 👋</h1>
          <p>Here's what's happening with your store today.</p>
        </div>
        <div class="date-range">
          <button class="date-btn">
            <i class="fas fa-calendar-alt"></i>
            Last 30 Days
            <i class="fas fa-chevron-down"></i>
          </button>
        </div>
      </div>

      <!-- KPI Cards with Modern Design -->
      <div class="kpi-grid">
        <div class="kpi-card revenue-card">
          <div class="kpi-header">
            <div class="kpi-icon">
              <i class="fas fa-dollar-sign"></i>
            </div>
            <div class="kpi-trend up">
              <i class="fas fa-arrow-up"></i>
              <span>+12.5%</span>
            </div>
          </div>
          <div class="kpi-body">
            <h3>Total Revenue</h3>
            <p class="kpi-value">$45,231</p>
            <div class="kpi-footer">
              <span class="kpi-subtitle">vs last month: $40,205</span>
            </div>
          </div>
          <div class="kpi-sparkline">
            <canvas id="sparkline1"></canvas>
          </div>
        </div>

        <div class="kpi-card orders-card">
          <div class="kpi-header">
            <div class="kpi-icon">
              <i class="fas fa-shopping-bag"></i>
            </div>
            <div class="kpi-trend up">
              <i class="fas fa-arrow-up"></i>
              <span>+8.1%</span>
            </div>
          </div>
          <div class="kpi-body">
            <h3>Total Orders</h3>
            <p class="kpi-value">1,423</p>
            <div class="kpi-footer">
              <span class="kpi-subtitle">vs last month: 1,316</span>
            </div>
          </div>
          <div class="kpi-sparkline">
            <canvas id="sparkline2"></canvas>
          </div>
        </div>

        <div class="kpi-card conversion-card">
          <div class="kpi-header">
            <div class="kpi-icon">
              <i class="fas fa-chart-pie"></i>
            </div>
            <div class="kpi-trend down">
              <i class="fas fa-arrow-down"></i>
              <span>-0.4%</span>
            </div>
          </div>
          <div class="kpi-body">
            <h3>Conversion Rate</h3>
            <p class="kpi-value">3.24%</p>
            <div class="kpi-footer">
              <span class="kpi-subtitle">vs last month: 3.25%</span>
            </div>
          </div>
          <div class="kpi-sparkline">
            <canvas id="sparkline3"></canvas>
          </div>
        </div>

        <div class="kpi-card aov-card">
          <div class="kpi-header">
            <div class="kpi-icon">
              <i class="fas fa-receipt"></i>
            </div>
            <div class="kpi-trend up">
              <i class="fas fa-arrow-up"></i>
              <span>+5.2%</span>
            </div>
          </div>
          <div class="kpi-body">
            <h3>Avg. Order Value</h3>
            <p class="kpi-value">$68.50</p>
            <div class="kpi-footer">
              <span class="kpi-subtitle">vs last month: $65.12</span>
            </div>
          </div>
          <div class="kpi-sparkline">
            <canvas id="sparkline4"></canvas>
          </div>
        </div>
      </div>

      <!-- Charts Section -->
      <div class="charts-section">
        <!-- Sales Chart -->
        <div class="chart-card large-chart">
          <div class="chart-header">
            <div>
              <h3><i class="fas fa-chart-line"></i> Revenue Overview</h3>
              <p class="chart-subtitle">Monthly revenue trend</p>
            </div>
            <div class="chart-actions">
              <button class="chart-btn active">6M</button>
              <button class="chart-btn">1Y</button>
              <button class="chart-btn">All</button>
            </div>
          </div>
          <div class="chart-body" style="height: 320px;">
            <canvas id="salesChart"></canvas>
          </div>
        </div>

        <!-- Category Chart -->
        <div class="chart-card medium-chart">
          <div class="chart-header">
            <div>
              <h3><i class="fas fa-tags"></i> Sales by Category</h3>
              <p class="chart-subtitle">Top performing categories</p>
            </div>
          </div>
          <div class="chart-body" style="height: 320px;">
            <canvas id="categoryChart"></canvas>
          </div>
        </div>
      </div>

      <!-- Recent Orders Table -->
      <div class="table-section">
        <div class="table-card">
          <div class="table-header">
            <div>
              <h3><i class="fas fa-list-ul"></i> Recent Orders</h3>
              <p class="table-subtitle">Latest transactions from your store</p>
            </div>
            <div class="table-actions">
              <button class="table-filter-btn">
                <i class="fas fa-filter"></i>
                Filter
              </button>
              <button class="table-export-btn">
                <i class="fas fa-download"></i>
                Export
              </button>
            </div>
          </div>
          <div class="table-container">
            <table class="data-table">
              <thead>
                <tr>
                  <th>Order ID</th>
                  <th>Customer</th>
                  <th>Product</th>
                  <th>Date</th>
                  <th>Amount</th>
                  <th>Status</th>
                  <th>Actions</th>
                </tr>
              </thead>
              <tbody>
                <tr>
                  <td><span class="order-id">#ORD-1001</span></td>
                  <td>
                    <div class="customer-cell">
                      <img src="https://i.pravatar.cc/40?img=1" alt="Customer">
                      <span>John Doe</span>
                    </div>
                  </td>
                  <td>MacBook Pro 16"</td>
                  <td>Jan 15, 2024</td>
                  <td><span class="amount">$2,499</span></td>
                  <td><span class="status-badge delivered">Delivered</span></td>
                  <td>
                    <button class="action-icon-btn"><i class="fas fa-eye"></i></button>
                    <button class="action-icon-btn"><i class="fas fa-ellipsis-v"></i></button>
                  </td>
                </tr>
                <tr>
                  <td><span class="order-id">#ORD-1002</span></td>
                  <td>
                    <div class="customer-cell">
                      <img src="https://i.pravatar.cc/40?img=5" alt="Customer">
                      <span>Jane Smith</span>
                    </div>
                  </td>
                  <td>iPhone 15 Pro Case</td>
                  <td>Jan 16, 2024</td>
                  <td><span class="amount">$49</span></td>
                  <td><span class="status-badge shipped">Shipped</span></td>
                  <td>
                    <button class="action-icon-btn"><i class="fas fa-eye"></i></button>
                    <button class="action-icon-btn"><i class="fas fa-ellipsis-v"></i></button>
                  </td>
                </tr>
                <tr>
                  <td><span class="order-id">#ORD-1003</span></td>
                  <td>
                    <div class="customer-cell">
                      <img src="https://i.pravatar.cc/40?img=12" alt="Customer">
                      <span>Mike Johnson</span>
                    </div>
                  </td>
                  <td>Sony WH-1000XM5</td>
                  <td>Jan 17, 2024</td>
                  <td><span class="amount">$399</span></td>
                  <td><span class="status-badge delivered">Delivered</span></td>
                  <td>
                    <button class="action-icon-btn"><i class="fas fa-eye"></i></button>
                    <button class="action-icon-btn"><i class="fas fa-ellipsis-v"></i></button>
                  </td>
                </tr>
                <tr>
                  <td><span class="order-id">#ORD-1004</span></td>
                  <td>
                    <div class="customer-cell">
                      <img src="https://i.pravatar.cc/40?img=20" alt="Customer">
                      <span>Sarah Williams</span>
                    </div>
                  </td>
                  <td>iPad Air 256GB</td>
                  <td>Jan 18, 2024</td>
                  <td><span class="amount">$749</span></td>
                  <td><span class="status-badge processing">Processing</span></td>
                  <td>
                    <button class="action-icon-btn"><i class="fas fa-eye"></i></button>
                    <button class="action-icon-btn"><i class="fas fa-ellipsis-v"></i></button>
                  </td>
                </tr>
                <tr>
                  <td><span class="order-id">#ORD-1005</span></td>
                  <td>
                    <div class="customer-cell">
                      <img src="https://i.pravatar.cc/40?img=8" alt="Customer">
                      <span>David Brown</span>
                    </div>
                  </td>
                  <td>Apple Watch Series 9</td>
                  <td>Jan 19, 2024</td>
                  <td><span class="amount">$429</span></td>
                  <td><span class="status-badge shipped">Shipped</span></td>
                  <td>
                    <button class="action-icon-btn"><i class="fas fa-eye"></i></button>
                    <button class="action-icon-btn"><i class="fas fa-ellipsis-v"></i></button>
                  </td>
                </tr>
              </tbody>
            </table>
          </div>
          <div class="table-footer">
            <div class="table-info">
              Showing 1-5 of 1,423 orders
            </div>
            <div class="table-pagination">
              <button class="pagination-btn" disabled><i class="fas fa-chevron-left"></i></button>
              <button class="pagination-btn active">1</button>
              <button class="pagination-btn">2</button>
              <button class="pagination-btn">3</button>
              <span>...</span>
              <button class="pagination-btn">285</button>
              <button class="pagination-btn"><i class="fas fa-chevron-right"></i></button>
            </div>
          </div>
        </div>
      </div>
</div>