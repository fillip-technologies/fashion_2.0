<!-- DataTables CSS -->
<link rel="stylesheet" href="https://cdn.datatables.net/1.13.4/css/jquery.dataTables.min.css">

<!-- jQuery & DataTables JS -->
<script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
<script src="https://cdn.datatables.net/1.13.4/js/jquery.dataTables.min.js"></script>

<style>
    /* Global DataTables Custom Styling & Hover Color Fix */
    .dataTables_wrapper .dataTables_paginate .paginate_button {
        padding: 5px 12px !important;
        border-radius: 8px !important;
        border: 1px solid #e2e8f0 !important;
        font-size: 13px !important;
        font-weight: 600 !important;
        color: #475569 !important;
        background: #ffffff !important;
        margin-left: 4px !important;
        transition: all 0.2s ease !important;
    }

    .dataTables_wrapper .dataTables_paginate .paginate_button:hover {
        background: #f1f5f9 !important;
        color: #0f172a !important; /* Dark/Black text on hover */
        border-color: #cbd5e1 !important;
    }

    .dataTables_wrapper .dataTables_paginate .paginate_button.current,
    .dataTables_wrapper .dataTables_paginate .paginate_button.current:hover {
        background: linear-gradient(135deg, #e73c7e 0%, #c72a6c 100%) !important;
        color: #ffffff !important; /* Active page text white */
        border-color: #e73c7e !important;
        box-shadow: 0 3px 8px rgba(231, 60, 126, 0.22) !important;
    }
</style>

<script>
    $(document).ready(function () {
        $('table.data-table').each(function () {
            let customConfig = $(this).data('config') || {};
            
            $(this).DataTable(Object.assign({
                pageLength: 10,
                responsive: true
            }, customConfig));
        });
    });
</script>
