<aside id="sidebar" class="sidebar">

    <ul class="sidebar-nav" id="sidebar-nav">

      <li class="nav-item">
        <a class="nav-link {{ request()->is('/') ? '' : 'collapsed' }}" href="/">
          <i class="bi bi-grid"></i>
          <span>Dashboard</span>
        </a>
      </li><!-- End Dashboard Nav -->

      {{-- ================= MASTER ================= --}}
      @php
          $masterRoutes = [
              'mbrand.index', 'mbranch.index', 'mcls.index', 'mcindu.index', 'cusmas.index',
              'mdepo.index', 'formc.index', 'mitype.index', 'mpromas.index', 'mpgrup.index',
              'register', 'roles.index', 'msreno.index', 'mstmas.index', 'msgrup.index', 'ssgrup.index'
          ];
      @endphp
      @if(auth()->user()->hasAnyMenuAccess($masterRoutes))
      <li class="nav-item">
        <a class="nav-link collapsed" data-bs-target="#master-nav" data-bs-toggle="collapse" href="#">
          <i class="bi bi-menu-button-wide"></i><span>Master</span><i class="bi bi-chevron-down ms-auto"></i>
        </a>
        <ul id="master-nav" class="nav-content collapse" data-bs-parent="#sidebar-nav">
          @if(auth()->user()->hasMenuAccess('mbrand.index'))
            <li><a href="/mbrand"><i class="bi bi-circle"></i><span>Brand</span></a></li>
          @endif
          @if(auth()->user()->hasMenuAccess('mbranch.index'))
            <li><a href="/mbranch"><i class="bi bi-circle"></i><span>Branch</span></a></li>
          @endif
          @if(auth()->user()->hasMenuAccess('mcls.index'))
            <li><a href="/mcls"><i class="bi bi-circle"></i><span>Class</span></a></li>
          @endif
          @if(auth()->user()->hasMenuAccess('mcindu.index'))
            <li><a href="/mcindu"><i class="bi bi-circle"></i><span>Customer Industry</span></a></li>
          @endif
          @if(auth()->user()->hasMenuAccess('cusmas.index'))
            <li><a href="/cusmas"><i class="bi bi-circle"></i><span>Customer Master</span></a></li>
          @endif
          @if(auth()->user()->hasMenuAccess('mdepo.index'))
            <li><a href="/mdepo"><i class="bi bi-circle"></i><span>Depo</span></a></li>
          @endif
          @if(auth()->user()->hasMenuAccess('formc.index'))
            <li><a href="{{ route('formc.index') }}"><i class="bi bi-circle"></i><span>Form Code</span></a></li>
          @endif
          @if(auth()->user()->hasMenuAccess('mitype.index'))
            <li><a href="/mitype"><i class="bi bi-circle"></i><span>Inventory Type</span></a></li>
          @endif
          @if(auth()->user()->hasMenuAccess('mpromas.index'))
            <li><a href="/mpromas"><i class="bi bi-circle"></i><span>Product</span></a></li>
          @endif
          @if(auth()->user()->hasMenuAccess('mpgrup.index'))
            <li><a href="/mpgrup"><i class="bi bi-circle"></i><span>Product Group</span></a></li>
          @endif
          @if(auth()->user()->hasMenuAccess('register'))
            <li class="{{ request()->is('register') ? 'active' : '' }}">
              <a href="/register"><i class="bi bi-circle"></i><span>Register</span></a>
            </li>
          @endif
          @if(auth()->user()->hasMenuAccess('roles.index'))
            <li class="{{ request()->is('roles-permissions') ? 'active' : '' }}">
              <a href="{{ route('roles.index') }}"><i class="bi bi-circle"></i><span>Role Permission</span></a>
            </li>
          @endif
          @if(auth()->user()->hasMenuAccess('msreno.index'))
            <li><a href="/msreno"><i class="bi bi-circle"></i><span>Sales Rep</span></a></li>
          @endif
          @if(auth()->user()->hasMenuAccess('mstmas.index'))
            <li><a href="/mstmas"><i class="bi bi-circle"></i><span>Shipment</span></a></li>
          @endif
          @if(auth()->user()->hasMenuAccess('msgrup.index'))
            <li><a href="/msgrup"><i class="bi bi-circle"></i><span>SubGroup</span></a></li>
          @endif
          @if(auth()->user()->hasMenuAccess('ssgrup.index'))
            <li><a href="/ssgrup"><i class="bi bi-circle"></i><span>SubSubGroup</span></a></li>
          @endif
        </ul>
      </li>
      @endif

      {{-- ================= F & A ================= --}}
      @php
          $fnaReportRoutes = [
              'aging_ar_by_invoice.create', 'ar_woff_list.create', 'buku_penjualan.create',
              'cust_trans_history.create', 'outstanding_ap_payment.create', 'payment_list.create'
          ];
          $fnaRoutes = array_merge([
              'ap_payment.index', 'cn_dp_project.index', 'cn_retail.index', 'cn_teknik.index',
              'dp_inv_rel.index', 'invoice_payment.index', 'project_inv_rel.index',
              'retail_inv_rel.index', 'writeoff_ar.index'
          ], $fnaReportRoutes);
      @endphp
      @if(auth()->user()->hasAnyMenuAccess($fnaRoutes))
      <li class="nav-item">
        <a class="nav-link collapsed" data-bs-target="#fna-nav" data-bs-toggle="collapse" href="#">
          <i class="bi bi-calculator-fill"></i><span>F & A</span><i class="bi bi-chevron-down ms-auto"></i>
        </a>
        <ul id="fna-nav" class="nav-content collapse" data-bs-parent="#sidebar-nav">
          @if(auth()->user()->hasMenuAccess('ap_payment.index'))
            <li><a href="{{ route('ap_payment.index') }}"><i class="bi bi-circle"></i><span>AP Payment</span></a></li>
          @endif
          @if(auth()->user()->hasMenuAccess('cn_dp_project.index'))
            <li><a href="{{ route('cn_dp_project.index') }}"><i class="bi bi-circle"></i><span>CN DP/Project</span></a></li>
          @endif
          @if(auth()->user()->hasMenuAccess('cn_retail.index'))
            <li><a href="{{ route('cn_retail.index') }}"><i class="bi bi-circle"></i><span>CN Retail</span></a></li>
          @endif
          @if(auth()->user()->hasMenuAccess('cn_teknik.index'))
            <li><a href="{{ route('cn_teknik.index') }}"><i class="bi bi-circle"></i><span>CN Teknik</span></a></li>
          @endif
          @if(auth()->user()->hasMenuAccess('dp_inv_rel.index'))
            <li><a href="{{ route('dp_inv_rel.index') }}"><i class="bi bi-circle"></i><span>DP Invoice Release</span></a></li>
          @endif
          @if(auth()->user()->hasMenuAccess('invoice_payment.index'))
            <li><a href="{{ route('invoice_payment.index') }}"><i class="bi bi-circle"></i><span>Invoice Payment</span></a></li>
          @endif
          @if(auth()->user()->hasMenuAccess('project_inv_rel.index'))
            <li><a href="{{ route('project_inv_rel.index') }}"><i class="bi bi-circle"></i><span>Project Invoice Release</span></a></li>
          @endif
          @if(auth()->user()->hasMenuAccess('retail_inv_rel.index'))
            <li><a href="{{ route('retail_inv_rel.index') }}"><i class="bi bi-circle"></i><span>Retail Invoice Release</span></a></li>
          @endif
          @if(auth()->user()->hasMenuAccess('writeoff_ar.index'))
            <li><a href="{{ route('writeoff_ar.index') }}"><i class="bi bi-circle"></i><span>Write Off A/R</span></a></li>
          @endif

          @if(auth()->user()->hasAnyMenuAccess($fnaReportRoutes))
          <li class="nav-item">
            <a class="nav-link collapsed" data-bs-target="#subFna-nav" data-bs-toggle="collapse" href="#">
              <i class="bi bi-file-earmark-text"></i><span>Reports</span>
              <i class="bi bi-chevron-down ms-auto"></i>
            </a>
            <ul id="subFna-nav" class="nav-content collapse" data-bs-parent="#fna-nav">
              @if(auth()->user()->hasMenuAccess('aging_ar_by_invoice.create'))
                <li><a href="{{ route('aging_ar_by_invoice.create') }}"><i class="bi bi-circle"></i><span>Aging Ar By Invoice List</span></a></li>
              @endif
              @if(auth()->user()->hasMenuAccess('ar_woff_list.create'))
                <li><a href="{{ route('ar_woff_list.create') }}"><i class="bi bi-circle"></i><span>AR Write Off List</span></a></li>
              @endif
              @if(auth()->user()->hasMenuAccess('buku_penjualan.create'))
                <li><a href="{{ route('buku_penjualan.create') }}"><i class="bi bi-circle"></i><span>Buku Penjualan</span></a></li>
              @endif
              @if(auth()->user()->hasMenuAccess('cust_trans_history.create'))
                <li><a href="{{ route('cust_trans_history.create') }}"><i class="bi bi-circle"></i><span>Customer Transaction History</span></a></li>
              @endif
              @if(auth()->user()->hasMenuAccess('outstanding_ap_payment.create'))
                <li><a href="{{ route('outstanding_ap_payment.create') }}"><i class="bi bi-circle"></i><span>Outstanding AP Payment List</span></a></li>
              @endif
              @if(auth()->user()->hasMenuAccess('payment_list.create'))
                <li><a href="{{ route('payment_list.create') }}"><i class="bi bi-circle"></i><span>Payment List</span></a></li>
              @endif
            </ul>
          </li>
          @endif
        </ul>
      </li>
      @endif

      {{-- ================= LOGISTIC ================= --}}
      @php
          $logisticReportRoutes = ['nsp.create', 'sms.create', 'ss.index', 'sc.create', 'osr.create'];
          $logisticRoutes = array_merge(['bbk.index', 'bbm.index', 'bpb.index'], $logisticReportRoutes);
      @endphp
      @if(auth()->user()->hasAnyMenuAccess($logisticRoutes))
      <li class="nav-item">
        <a class="nav-link collapsed" data-bs-target="#logistic-nav" data-bs-toggle="collapse" href="#">
          <i class="bi bi-truck"></i><span>Logistic</span><i class="bi bi-chevron-down ms-auto"></i>
        </a>
        <ul id="logistic-nav" class="nav-content collapse" data-bs-parent="#sidebar-nav">
          @if(auth()->user()->hasMenuAccess('bbk.index'))
            <li><a href="{{ route('bbk.index') }}"><i class="bi bi-circle"></i><span>Keluar</span></a></li>
          @endif
          @if(auth()->user()->hasMenuAccess('bbm.index'))
            <li><a href="{{ route('bbm.index') }}"><i class="bi bi-circle"></i><span>Masuk</span></a></li>
          @endif
          @if(auth()->user()->hasMenuAccess('bpb.index'))
            <li><a href="{{ route('bpb.index') }}"><i class="bi bi-circle"></i><span>BPB (Bon Permintaan Barang)</span></a></li>
          @endif

          @if(auth()->user()->hasAnyMenuAccess($logisticReportRoutes))
          <li class="nav-item">
            <a class="nav-link collapsed" data-bs-target="#subLogistic-nav" data-bs-toggle="collapse" href="#">
              <i class="bi bi-file-earmark-text"></i><span>Reports</span>
              <i class="bi bi-chevron-down ms-auto"></i>
            </a>
            <ul id="subLogistic-nav" class="nav-content collapse" data-bs-parent="#logistic-nav">
              @if(auth()->user()->hasMenuAccess('nsp.create'))
                <li><a href="{{ route('nsp.create') }}"><i class="bi bi-circle"></i><span>National stock Position</span></a></li>
              @endif
              @if(auth()->user()->hasMenuAccess('sms.create'))
                <li><a href="{{ route('sms.create') }}"><i class="bi bi-circle"></i><span>Stock Movement Summary</span></a></li>
              @endif
              @if(auth()->user()->hasMenuAccess('ss.index'))
                <li><a href="{{ route('ss.index') }}"><i class="bi bi-circle"></i><span>Stock Status</span></a></li>
              @endif
              @if(auth()->user()->hasMenuAccess('sc.create'))
                <li><a href="{{ route('sc.create') }}"><i class="bi bi-circle"></i><span>Stock Card</span></a></li>
              @endif
              @if(auth()->user()->hasMenuAccess('osr.create'))
                <li><a href="{{ route('osr.create') }}"><i class="bi bi-circle"></i><span>Outstanding Stock Requisition</span></a></li>
              @endif
            </ul>
          </li>
          @endif
        </ul>
      </li>
      @endif

      {{-- ================= MARKETING ================= --}}
      @php
          $mktReportRoutes = ['mkt.createMkt', 'mkt.createMktSs'];
          $mktRoutes = array_merge(['oc.index', 'oc_sb.index'], $mktReportRoutes);
      @endphp
      @if(auth()->user()->hasAnyMenuAccess($mktRoutes))
      <li class="nav-item">
        <a class="nav-link collapsed" data-bs-target="#marketing-nav" data-bs-toggle="collapse" href="#">
          <i class="bi bi-shop"></i><span>Marketing</span><i class="bi bi-chevron-down ms-auto"></i>
        </a>
        <ul id="marketing-nav" class="nav-content collapse" data-bs-parent="#sidebar-nav">
          @if(auth()->user()->hasMenuAccess('oc.index'))
            <li><a href="{{ route('oc.index') }}"><i class="bi bi-circle"></i><span>OC Retail (SA)</span></a></li>
          @endif
          @if(auth()->user()->hasMenuAccess('oc_sb.index'))
            <li><a href="{{ route('oc_sb.index') }}"><i class="bi bi-circle"></i><span>OC Project (SB)</span></a></li>
          @endif

          @if(auth()->user()->hasAnyMenuAccess($mktReportRoutes))
          <li class="nav-item">
            <a class="nav-link collapsed" data-bs-target="#subMarketing-nav" data-bs-toggle="collapse" href="#">
              <i class="bi bi-file-earmark-text"></i><span>Reports</span>
              <i class="bi bi-chevron-down ms-auto"></i>
            </a>
            <ul id="subMarketing-nav" class="nav-content collapse" data-bs-parent="#marketing-nav">
              @if(auth()->user()->hasMenuAccess('mkt.createMkt'))
                <li><a href="{{ route('mkt.createMkt') }}"><i class="bi bi-circle"></i><span>Sales Report/Sales Rep</span></a></li>
              @endif
              @if(auth()->user()->hasMenuAccess('mkt.createMktSs'))
                <li><a href="{{ route('mkt.createMktSs') }}"><i class="bi bi-circle"></i><span>Sales Report/Product Group</span></a></li>
              @endif
            </ul>
          </li>
          @endif
        </ul>
      </li>
      @endif

      {{-- ================= PRODUCTION ================= --}}
      @php
          $prodRoutes = ['wo.index', 'outstandingwo.create'];
      @endphp
      @if(auth()->user()->hasAnyMenuAccess($prodRoutes))
      <li class="nav-item">
        <a class="nav-link collapsed" data-bs-target="#production-nav" data-bs-toggle="collapse" href="#">
          <i class="bi bi-building-gear"></i><span>Production</span><i class="bi bi-chevron-down ms-auto"></i>
        </a>
        <ul id="production-nav" class="nav-content collapse" data-bs-parent="#sidebar-nav">
          @if(auth()->user()->hasMenuAccess('wo.index'))
            <li><a href="{{ route('wo.index') }}"><i class="bi bi-circle"></i><span>Work Order</span></a></li>
          @endif
          @if(auth()->user()->hasMenuAccess('outstandingwo.create'))
          <li class="nav-item">
            <a class="nav-link collapsed" data-bs-target="#subProduction-nav" data-bs-toggle="collapse" href="#">
              <i class="bi bi-file-earmark-text"></i><span>Reports</span>
              <i class="bi bi-chevron-down ms-auto"></i>
            </a>
            <ul id="subProduction-nav" class="nav-content collapse" data-bs-parent="#production-nav">
              <li><a href="{{ route('outstandingwo.create') }}"><i class="bi bi-circle"></i><span>Outstanding WO</span></a></li>
            </ul>
          </li>
          @endif
        </ul>
      </li>
      @endif

      {{-- ================= PURCHASING ================= --}}
      @php
          $purchasingRoutes = ['blawb.index', 'invoice.index', 'tpo.index', 'outstandingpo.create'];
      @endphp
      @if(auth()->user()->hasAnyMenuAccess($purchasingRoutes))
      <li class="nav-item">
        <a class="nav-link collapsed" data-bs-target="#purchasing-nav" data-bs-toggle="collapse" href="#">
          <i class="bi bi-cart"></i><span>Purchasing</span><i class="bi bi-chevron-down ms-auto"></i>
        </a>
        <ul id="purchasing-nav" class="nav-content collapse" data-bs-parent="#sidebar-nav">
          @if(auth()->user()->hasMenuAccess('blawb.index'))
            <li><a href="{{ route('blawb.index') }}"><i class="bi bi-circle"></i><span>BL / AWB</span></a></li>
          @endif
          @if(auth()->user()->hasMenuAccess('invoice.index'))
            <li><a href="{{ route('invoice.index') }}"><i class="bi bi-circle"></i><span>Invoice</span></a></li>
          @endif
          @if(auth()->user()->hasMenuAccess('tpo.index'))
            <li><a href="{{ route('tpo.index') }}"><i class="bi bi-circle"></i><span>PO</span></a></li>
          @endif
          @if(auth()->user()->hasMenuAccess('outstandingpo.create'))
          <li class="nav-item">
            <a class="nav-link collapsed" data-bs-target="#subPurchasing-nav" data-bs-toggle="collapse" href="#">
              <i class="bi bi-file-earmark-text"></i><span>Reports</span>
              <i class="bi bi-chevron-down ms-auto"></i>
            </a>
            <ul id="subPurchasing-nav" class="nav-content collapse" data-bs-parent="#purchasing-nav">
              <li><a href="{{ route('outstandingpo.create') }}"><i class="bi bi-circle"></i><span>Outstanding PO</span></a></li>
            </ul>
          </li>
          @endif
        </ul>
      </li>
      @endif

      {{-- ================= TEKNIK ================= --}}
      @php
          $teknikRoutes = [
              'delivery_note.index', 'gr.index', 'maintenance_contract.index',
              'mc_invoice_release.index', 'service_invoice_release.index'
          ];
      @endphp
      @if(auth()->user()->hasAnyMenuAccess($teknikRoutes))
      <li class="nav-item">
        <a class="nav-link collapsed" data-bs-target="#teknik-nav" data-bs-toggle="collapse" href="#">
          <i class="bi bi-tools"></i><span>Teknik</span><i class="bi bi-chevron-down ms-auto"></i>
        </a>
        <ul id="teknik-nav" class="nav-content collapse" data-bs-parent="#sidebar-nav">
          @if(auth()->user()->hasMenuAccess('delivery_note.index'))
            <li><a href="{{ route('delivery_note.index') }}"><i class="bi bi-circle"></i><span>Delivery Note (DN)</span></a></li>
          @endif
          @if(auth()->user()->hasMenuAccess('gr.index'))
            <li><a href="{{ route('gr.index') }}"><i class="bi bi-circle"></i><span>Garantie Card Release (GR)</span></a></li>
          @endif
          @if(auth()->user()->hasMenuAccess('maintenance_contract.index'))
            <li><a href="{{ route('maintenance_contract.index') }}"><i class="bi bi-circle"></i><span>Mantenance Contract (MC)</span></a></li>
          @endif
          @if(auth()->user()->hasMenuAccess('mc_invoice_release.index'))
            <li><a href="{{ route('mc_invoice_release.index') }}"><i class="bi bi-circle"></i><span>Maintenance Contract Invoice Release (SD)</span></a></li>
          @endif
          @if(auth()->user()->hasMenuAccess('service_invoice_release.index'))
            <li><a href="{{ route('service_invoice_release.index') }}"><i class="bi bi-circle"></i><span>Sevice Invoice Release (SD)</span></a></li>
          @endif
        </ul>
      </li>
      @endif

      {{-- ================= CLOSING ================= --}}
      @if(auth()->user()->hasMenuAccess('close_period.create'))
      <li class="nav-item">
        <a class="nav-link collapsed" data-bs-target="#closing-nav" data-bs-toggle="collapse" href="#">
          <i class="bi bi-calendar"></i><span>Closing</span><i class="bi bi-chevron-down ms-auto"></i>
        </a>
        <ul id="closing-nav" class="nav-content collapse" data-bs-parent="#sidebar-nav">
          <li><a href="{{ route('close_period.create') }}"><i class="bi bi-circle"></i><span>Close Period</span></a></li>
        </ul>
      </li>
      @endif

    </ul>

</aside>
