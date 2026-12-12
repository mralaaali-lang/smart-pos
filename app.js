let cart = {};
let orderNumber = 1;
let currentUser = "cashier";
const transparentImg = 'data:image/png;base64,iVBORw0KGgoAAAANSUhEUgAAAAEAAAABCAQAAAC1HAwCAAAAC0lEQVR42mNkYAAAAAYAAjCB0C8AAAAASUVORK5CYII=';

function switchUser(user) {
    currentUser = user;
    const loginTitle = document.getElementById('loginTitle');
    const tabAdmin = document.getElementById('tabAdmin');
    const tabCashier = document.getElementById('tabCashier');
    if(loginTitle) loginTitle.innerText = (user === 'admin' ? "دخول المدير" : "دخول الكاشير");
    if(tabAdmin) tabAdmin.classList.toggle('active', user === 'admin');
    if(tabCashier) tabCashier.classList.toggle('active', user === 'cashier');
}
function login() {
    document.getElementById('loginBox').style.display = 'none';
    if(currentUser === 'admin') {
        document.getElementById('adminDashboard').style.display = 'flex';
        document.getElementById('posSystem').style.display = 'none';
        showDashboard();
    } else {
        document.getElementById('posSystem').style.display = 'flex';
        document.getElementById('adminDashboard').style.display = 'none';
        showCategories();
    }
}
function logout() {
    if(confirm("هل أنت متأكد من تسجيل الخروج؟")) {
        location.reload();
    }
}
function showCategories() {
    let html = "";
    const colors = ['#6f42c1', '#20c997', '#ffc107', '#fd7e14', '#e83e8c'];
    let colorIndex = 0;
    for (let c in menuData) {
        let firstItem = menuData[c][0];
        let img = (firstItem?.image && firstItem?.image !== 'null') ? 'uploads/' + firstItem.image : transparentImg;
        let selectedColor = colors[colorIndex % colors.length];
        colorIndex++;
        html += `
            <div class="product-card"
                 style="background-color: ${selectedColor}; background-image: url('${img}'); background-blend-mode: multiply;"
                 onclick="showItems('${c}')"
                 onerror="this.style.backgroundImage='none'">
                <div class="product-overlay">
                    <span style="font-size:18px; font-weight:bold; color: white;">${c}</span>
                </div>
            </div>`;
    }
    document.getElementById("productsGrid").innerHTML = html;
}

function showItems(cat){ let html=""; if(menuData[cat]){ menuData[cat].forEach(item=>{ let imgSrc=(item.image && item.image !== 'null') ? 'uploads/'+item.image : transparentImg; html+=`<div class="product-card" style="background-color:#444; background-image:url('${imgSrc}')" onclick="addToCart('${item.name}',${item.price},${item.id})" onerror="this.style.backgroundImage='none'"><div class="product-overlay"><div style="font-size:16px; font-weight:bold;">${item.name}</div><div style="font-size:14px; color:#ffc107; font-weight:bold;">${item.price} ج.م</div></div></div>`; }); } html+=`<button class="back-btn" onclick="showCategories()">↩ العودة للأقسام</button>`; document.getElementById("productsGrid").innerHTML=html;
}

function addToCart(name,price,id){if(cart[name]){cart[name].qty++;}else{cart[name]={id:id,qty:1,price:price};}updateCart();
}

function updateCart() {
    let div = document.getElementById("cartContainer");
    if(Object.keys(cart).length === 0) {
        div.innerHTML = "<p style='text-align:center; color:#bbb; margin-top:50px;'>السلة فارغة</p>";
        document.getElementById("totalDisplay").innerText = "0.00 ج.م";
        return;
    }
    let html = "<table><tr><th>الصنف</th><th>ق</th><th>سعر</th></tr>";
    let sub = 0;
    for(let n in cart) {
        let p = cart[n].price * cart[n].qty;
        sub += p;
        html += `<tr><td>${n}</td><td>${cart[n].qty}</td><td>${p}</td></tr>`;
    }
    html += "</table>";
    div.innerHTML = html;
    let tax = sub * 0.14;
    document.getElementById("invoiceDetails").innerText = `مجموع: ${sub} | ضريبة: ${tax.toFixed(2)}`;
    document.getElementById("totalDisplay").innerText = (sub + tax).toFixed(2) + " ج.م";
}
function showTab(tab, el) {
    const adminContent = document.getElementById('adminContent');
    if (!adminContent) return;
    document.querySelectorAll('.sidebar-item').forEach(i => i.classList.remove('active'));
    if(el) el.classList.add('active');
    const pages = {
    'items': 'manage_items.php',
    'categories': 'manage_categories.php',
    'suppliers': 'manage_suppliers.php',
    'manage_settings': 'manage_stores_list.php',
    'add_new_store': 'manage_settings.php',
    'purchase_inv': 'purchase_invoices.php',
    'orders': 'orders_history.php',
    'reports': 'reports_hub.php',
    'user_management': 'manage_users.php',
    'sales_returns': 'sales_returns.php',
    'purchase_returns': 'purchase_returns.php'
};
    if (dashboardInterval) clearInterval(dashboardInterval);
    let url = pages[tab] || 'dashboard_summary.php';
    adminContent.innerHTML = '<div style="padding:50px; text-align:center;">جاري تحميل الصفحة...</div>';
    fetch(url)
        .then(response => {
            if (!response.ok) throw new Error('الملف غير موجود: ' + url);
            return response.text();
        })
        .then(html => {
            adminContent.innerHTML = html;
            if (typeof initializeTabData === "function") {
                initializeTabData(tab);
            }
        })
        .catch(err => {
            adminContent.innerHTML = `<div style="color:red; padding:20px;">⚠️ خطأ: ${err.message}</div>`;
        });
}
function initializeTabData(tab) {
    console.log("Initializing data for tab:", tab);
    switch (tab) {
        case 'items': loadItemsData(); break;
        case 'categories': loadCategoriesList(); break;
        case 'branch': loadBranchesList(); break;
        case 'stores': loadStoresList(); break;
        case 'suppliers': loadSuppliersList(); break;
        case 'orders': loadOrders(); break;
        case 'purchase_inv': loadPurchasePageData(); break;
        case 'reports':
            showReportTab('sales_rep');
            break;
        case 'users':
        case 'user_management':
            loadUsersList();
            break;
        default:
            console.log("No specific data loader for:", tab);
    }
}
function toggleGroup(id) {
    const content = document.getElementById(id);
    if(content) {
        const isHidden = (content.style.display === "none" || content.style.display === "");
        content.style.display = isHidden ? "block" : "none";
        const title = content.previousElementSibling;
        const arrow = title.querySelector('span');
        if(arrow) arrow.innerHTML = isHidden ? "▲" : "▼";
    }
}
function loadItemsData() {
    const tableBody = document.getElementById('itemsTableBody');
    const categorySelect = document.getElementById('category_id');
    fetch('get_categories.php')
    .then(r => r.json())
    .then(categories => {
        if(categorySelect) {
            categorySelect.innerHTML = '<option value="">-- اختر القسم --</option>' +
                categories.map(c => `<option value="${c.id}">${c.name}</option>`).join('');
        }
    });
    fetch('get_items.php')
    .then(r => r.json())
    .then(items => {
        if(!tableBody) return;
        tableBody.innerHTML = items.map(i => {
            const hasImg = i.image && i.image !== 'null';
            const finalSrc = hasImg ? `uploads/${i.image}` : transparentImg;
            return `<tr style="border-bottom:1px solid #eee;">
                <td style="padding:10px;"><img src="${finalSrc}" style="width:45px; height:45px; object-fit:cover; border-radius:5px; border:1px solid #eee;"></td>
                <td style="padding:10px;">
                    <b>${i.name}</b> 
                    ${i.is_raw == 1 ? '<br><small style="color:#198754; background:#e8f5e9; padding:2px 5px; border-radius:3px;">مادة خام</small>' : ''}
                </td>
                <td style="padding:10px; color:#666;">${i.category_name || 'بدون قسم'}</td>
                <td style="padding:10px; font-weight:bold;">${parseFloat(i.price).toFixed(2)} ج.م</td>
                <td style="padding:10px;">
                    <span style="color: ${i.stock_quantity < 5 ? 'red' : 'inherit'}; font-weight: ${i.stock_quantity < 5 ? 'bold' : 'normal'}">
                        ${i.stock_quantity}
                    </span>
                </td>
                <td style="padding:10px; text-align:center;">
                    <button onclick='editItem(${JSON.stringify(i).replace(/'/g, "&#39;")})' style="border:none; background:none; cursor:pointer; font-size:18px; margin-left:10px;">✏️</button>
                    <button onclick="deleteData('item','${i.id}')" style="border:none; background:none; cursor:pointer; font-size:18px; color:#dc3545;">🗑️</button>
                </td>
            </tr>`;
        }).join('');
        setTimeout(() => setupPagination('itemsTable', 10), 50);
    });
}
function openEditSettings(id) {
    const modal = document.createElement('div');
    modal.className = 'modal-overlay';
    modal.id = 'tempModal';
    modal.innerHTML = `
        <div class="modal-content">
            <span class="close-modal" onclick="document.getElementById('tempModal').remove()">&times;</span>
            <div id="modalBody" style="direction:rtl;">جاري تحميل البيانات...</div>
        </div>
    `;
    document.body.appendChild(modal);
    fetch('manage_settings.php?id=' + id)
        .then(r => r.text())
        .then(html => {
            document.getElementById('modalBody').innerHTML = html;
        })
        .catch(err => {
            document.getElementById('modalBody').innerHTML = "خطأ في تحميل البيانات";
        });
}
function previewLogo(event) {
    const reader = new FileReader();
    reader.onload = function() {
        const output = document.getElementById('liveLogoPreview');
        const text = document.getElementById('previewText');
        if(output) {
            output.src = reader.result;
            output.style.display = 'block';
        }
        if(text) text.style.display = 'none';
    };
    if (event.target.files[0]) {
        reader.readAsDataURL(event.target.files[0]);
    }
}

window.loadCategoriesList = function() {
    fetch('get_categories.php')
        .then(response => response.json())
        .then(data => {
            window.allCategories = data;
            renderCategoriesTable(data);
        })
        .catch(error => console.error('خطأ في جلب الأقسام:', error));
};

function renderCategoriesTable(data) {
    const tbody = document.getElementById('categoriesTableBody');
    if (!tbody) return;
    tbody.innerHTML = data.map(cat => {
        const imgPath = (cat.image && cat.image !== '') ? `uploads/${cat.image}` : transparentImg;
        return `
            <tr style="border-bottom: 1px solid #eee;">
                <td style="padding:10px; text-align:center;">
                    <img src="${imgPath}" style="width:50px; height:50px; border-radius:8px; object-fit:cover; border:1px solid #eee;">
                </td>
                <td style="padding:10px; font-weight:bold; color:#333;">${cat.name}</td>
                <td style="padding:10px; text-align:center;">
                    <button onclick='prepareEditCategory(${JSON.stringify(cat).replace(/'/g, "&#39;")})'
                            style="background:#ffc107; border:none; padding:7px 12px; border-radius:5px; cursor:pointer; color:#000;">✏️ تعديل</button>
                    <button onclick="deleteData('category', '${cat.id}')"
                            style="background:#dc3545; color:white; border:none; padding:7px 12px; border-radius:5px; cursor:pointer; margin-right:5px;">🗑️ حذف</button>
                </td>
            </tr>`;
    }).join('');
    setTimeout(() => setupPagination('categoriesTable', 10), 50);
}

window.saveCategory = function() {
    const nameInput = document.getElementById('cat_name');
    if (!nameInput || !nameInput.value.trim()) {
        alert("من فضلك أدخل اسم القسم أولاً");
        return;
    }
    handleFormSubmit('catForm', 'save_category.php', function() {
        loadCategoriesList();
        resetCategoryForm();
    });
};

function handleFormSubmit(formId, url, callback) {
    const form = document.getElementById(formId);
    if (!form) { alert("النموذج غير موجود"); return; }
    const formData = new FormData(form);
    fetch(url, {
        method: 'POST',
        body: formData
    })
    .then(r => r.text())
    .then(res => {
        alert(res);
        if (callback) callback();
    })
    .catch(err => {
        alert("خطأ في الاتصال: " + err.message);
    });
}

window.prepareEditCategory = function(cat) {
    document.getElementById('cat_name').value = cat.name;
    document.getElementById('cat_edit_id').value = cat.id;
    const btn = document.getElementById('submitBtn');
    if(btn) {
        btn.innerHTML = "🔄 تحديث بيانات القسم";
        btn.style.background = "#0d6efd";
    }
    document.getElementById('cat_name').focus();
};

function resetCategoryForm() {
    const form = document.getElementById('catForm');
    if(form) form.reset();
    const editId = document.getElementById('cat_edit_id');
    if(editId) editId.value = '';
    const btn = document.getElementById('submitBtn');
    if(btn) {
        btn.innerHTML = "✅ حفظ القسم";
        btn.style.background = "#198754";
    }
}

window.searchCategories = function(query) {
    if (!window.allCategories) return;
    const filtered = window.allCategories.filter(cat =>
        cat.name.toLowerCase().includes(query.toLowerCase())
    );
    renderCategoriesTable(filtered);
};

function saveSettings() {
    const form = document.getElementById('settingsForm');
    if(!form) return;
    const formData = new FormData(form);
    fetch('settings_handler.php', {
        method: 'POST',
        body: formData
    })
    .then(response => response.json())
    .then(data => {
        if (data.success) {
            alert(data.message);
            if(document.getElementById('tempModal')) {
                document.getElementById('tempModal').remove();
            }
            location.reload();
        } else {
            alert('خطأ: ' + data.message);
        }
    })
    .catch(error => {
        console.error('Error:', error);
        alert('حدث خطأ في معالجة الطلب. تأكد من اتصالك وحدّث الصفحة وحاول مجدداً.');
    });
}
function loadSuppliersList() {
    const tbody = document.getElementById('supplierTableBody');
    if (!tbody) return;
    fetch('manage_suppliers_handler.php?action=fetch')
    .then(r => r.json())
    .then(data => {
        tbody.innerHTML = data.map(s => `
            <tr style="border-bottom:1px solid #eee;">
                <td style="padding:12px;"><b>${s.name}</b></td>
                <td style="padding:12px;">${s.phone || '-'}</td>
                <td style="padding:12px; color:#666;">${s.address || '-'}</td>
                <td style="padding:12px; text-align:center;">
                    <button onclick='editSupplier(${JSON.stringify(s).replace(/'/g, "&#39;")})' style="border:none; background:none; cursor:pointer; font-size:18px; margin-left:10px;">✏️</button>
                    <button onclick="deleteData('supplier', '${s.id}')" style="border:none; background:none; color:red; cursor:pointer; font-size:18px;">🗑️</button>
                </td>
            </tr>
        `).join('');
        setTimeout(() => setupPagination('suppliersTable', 10), 50);
    });
}
function saveSupplier() {
    const id = document.getElementById('sup_id').value;
    const name = document.getElementById('sup_name').value;
    const phone = document.getElementById('sup_phone').value;
    const address = document.getElementById('sup_address').value;
    if (!name) return alert("أدخل اسم المورد على الأقل");
    const formData = new FormData();
    formData.append('id', id);
    formData.append('name', name);
    formData.append('phone', phone);
    formData.append('address', address);
    fetch('manage_suppliers_handler.php?action=save', { method: 'POST', body: formData })
    .then(r => r.text())
    .then(res => {
        alert("تم الحفظ");
        document.getElementById('supplierForm').reset();
        document.getElementById('sup_id').value = '';
        loadSuppliersList();
    });
}
function editSupplier(data) {
    document.getElementById('sup_id').value = data.id;
    document.getElementById('sup_name').value = data.name;
    document.getElementById('sup_phone').value = data.phone;
    document.getElementById('sup_address').value = data.address;
    document.getElementById('sup_name').focus();
}
function loadOrders() {
    const tbody = document.getElementById('ordersTableBody');
    if (!tbody) return;

    fetch('get_orders.php')
    .then(r => r.json())
    .then(data => {
        if (data.length === 0) {
            tbody.innerHTML = '<tr><td colspan="6" style="text-align:center; padding:20px;">لا توجد فواتير مسجلة بعد</td></tr>';
            return;
        }

        tbody.innerHTML = data.map(order => `
            <tr style="border-bottom:1px solid #eee; transition:0.2s;" onmouseover="this.style.background='#f9f9f9'" onmouseout="this.style.background='transparent'">
                <td style="padding:12px;"><b>#${order.id}</b></td>
                <td style="padding:12px; font-size:13px; color:#555;">${order.created_at}</td>
                <td style="padding:12px;">
                    <span style="background:${order.method === 'cash' ? '#e8f5e9' : '#e3f2fd'}; color:${order.method === 'cash' ? '#2e7d32' : '#1565c0'}; padding:3px 8px; border-radius:12px; font-size:12px;">
                        ${order.method === 'cash' ? '💵 كاش' : '💳 فيزا'}
                    </span>
                </td>
                <td style="padding:12px;">${parseFloat(order.tax).toFixed(2)} ج.م</td>
                <td style="padding:12px; font-weight:bold; color:#198754;">${parseFloat(order.total).toFixed(2)} ج.م</td>
                <td style="padding:12px; text-align:center;">
                    <button onclick="viewOrderDetails(${order.id})" style="border:none; background:none; cursor:pointer; font-size:18px;" title="عرض التفاصيل">👁️</button>
                    <button onclick="printOrder(${order.id})" style="border:none; background:none; cursor:pointer; font-size:18px; color:#666;" title="طباعة">🖨️</button>
                </td>
            </tr>
        `).join('');
        setTimeout(() => setupPagination('ordersTable', 10), 50);
    })
    .catch(err => console.error("Error loading orders:", err));
}
function filterOrders() {
    const dateVal = document.getElementById('filter_date').value;
    console.log("Filtering by date:", dateVal);
}
function viewOrderDetails(orderId) {
    fetch(`get_order_details.php?id=${orderId}`)
    .then(r => r.json())
    .then(items => {
        if (items.length === 0) {
            alert("لا توجد تفاصيل متوفرة لهذه الفاتورة.");
            return;
        }
        let modalContent = document.getElementById('modalContent');
        let modal = document.getElementById('orderModal');
        if (!modalContent || !modal) {
            let detailsText = `تفاصيل الفاتورة رقم #${orderId}:\n\n`;
            items.forEach(item => {
                detailsText += `- ${item.name} (الكمية: ${item.quantity}) - السعر: ${item.price} ج.م\n`;
            });
            alert(detailsText);
            return;
        }
        let content = `<div style="padding:20px; direction:rtl;">
            <h3>تفاصيل فاتورة رقم #${orderId}</h3>
            <table border="1" style="width:100%; margin-top:10px; border-collapse:collapse;">
                <tr>
                    <th>الصنف</th>
                    <th>الكمية</th>
                    <th>السعر</th>
                </tr>`;
        items.forEach(item => {
            content += `<tr>
                <td>${item.name}</td>
                <td>${item.quantity}</td>
                <td>${item.price} ج.م</td>
            </tr>`;
        });
        content += `</table>
        <button onclick="document.getElementById('orderModal').style.display='none'">
            إغلاق
        </button>
        </div>`;
        modalContent.innerHTML = content;
        modal.style.display = 'flex';
    })
    .catch(err => console.error("Error fetching order details:", err));
}
function loadPurchasePageData() {
    const supplierSelect = document.getElementById('p_supplier');
    const storeSelect = document.getElementById('p_store');
    const itemSelect = document.getElementById('p_item');
    if (!supplierSelect) return;
    fetch('manage_suppliers_handler.php?action=fetch')
    .then(r => r.json())
    .then(data => {
        supplierSelect.innerHTML = '<option value="">-- اختر المورد --</option>' +
            data.map(s => `<option value="${s.id}">${s.name}</option>`).join('');
    });
    fetch('get_items.php?raw=1')
    .then(r => r.json())
    .then(data => {
        itemSelect.innerHTML = '<option value="">-- ابحث عن الصنف --</option>' +
            data.map(i => `<option value="${i.id}">${i.name}</option>`).join('');
    });
}
let tempPurchaseList = [];
function addToPurchaseList() {
    const itemSelect = document.getElementById('p_item');
    const qty = document.getElementById('p_qty').value;
    const cost = document.getElementById('p_cost').value;
    if (!itemSelect.value || !qty || !cost) {
        alert("تأكد من اختيار الصنف والكمية والسعر");
        return;
    }
    const itemText = itemSelect.options[itemSelect.selectedIndex].text;
    const total = parseFloat(qty) * parseFloat(cost);
    tempPurchaseList.push({
        item_id: itemSelect.value,
        name: itemText,
        quantity: qty,
        cost: cost,
        total: total
    });
    renderPurchaseTable();
    document.getElementById('p_qty').value = '';
    document.getElementById('p_cost').value = '';
}
function renderPurchaseTable() {
    const tbody = document.getElementById('purchaseListBody');
    if (!tbody) return;
    tbody.innerHTML = tempPurchaseList.map((item, index) => `
        <tr style="border-bottom:1px solid #ddd;">
            <td style="padding:10px;">${item.name}</td>
            <td style="padding:10px;">${item.quantity}</td>
            <td style="padding:10px;">${parseFloat(item.cost).toFixed(2)}</td>
            <td style="padding:10px; font-weight:bold;">${item.total.toFixed(2)}</td>
            <td style="padding:10px;"><button onclick="removeFromPurchase(${index})" style="color:red; border:none; background:none; cursor:pointer;">❌</button></td>
        </tr>
    `).join('');
}
function removeFromPurchase(index) {
    tempPurchaseList.splice(index, 1);
    renderPurchaseTable();
}
function saveFullPurchaseInvoice() {
    const supplier = document.getElementById('p_supplier').value;
    const store = document.getElementById('p_store').value;
    if (!supplier || !store || tempPurchaseList.length === 0) {
        alert("يرجى اختيار المورد والمخزن وإضافة أصناف للفاتورة");
        return;
    }
    const data = {
        supplier_id: supplier,
        store_id: store,
        items: tempPurchaseList
    };
    fetch('save_purchase_handler.php', {
        method: 'POST',
        headers: { 'Content-Type': 'application/json' },
        body: JSON.stringify(data)
    })
    .then(r => r.text())
    .then(res => {
        alert("تم حفظ فاتورة المشتريات وتحديث المخزون ✅");
        tempPurchaseList = [];
        renderPurchaseTable();
        document.getElementById('purchaseForm').reset();
    });
}
function fetchOrderForReturn() {
    const orderId = document.getElementById('return_order_id').value;
    if (!orderId) return alert("من فضلك أدخل رقم الفاتورة");
    fetch(`get_order_details.php?id=${orderId}`)
    .then(r => r.json())
    .then(items => {
        if (items.length === 0) {
            alert("هذه الفاتورة غير موجودة أو لا تحتوي على أصناف");
            return;
        }
        const container = document.getElementById('returnDetailsContainer');
        const tbody = document.getElementById('returnItemsTableBody');
        container.style.display = 'block';
        tbody.innerHTML = items.map((item, index) => `
            <tr style="border-bottom:1px solid #eee;">
                <td style="padding:10px;">${item.name}</td>
                <td style="padding:10px;">${item.quantity}</td>
                <td style="padding:10px;">${item.price}</td>
                <td style="padding:10px;">
                    <input type="number" class="ret-qty" data-id="${item.item_id}" data-price="${item.price}"
                           max="${item.quantity}" min="0" value="0" oninput="calculateReturnTotal()"
                           style="width:60px; padding:5px;">
                </td>
                <td class="ret-subtotal" style="padding:10px; font-weight:bold;">0.00</td>
            </tr>
        `).join('');
    });
}
function calculateReturnTotal() {
    let grandTotal = 0;
    document.querySelectorAll('.ret-qty').forEach(input => {
        const qty = parseFloat(input.value) || 0;
        const price = parseFloat(input.dataset.price);
        const subtotal = qty * price;
        const row = input.closest('tr');
        if (row) {
            const sub = row.querySelector('.ret-subtotal');
            if (sub) sub.innerText = subtotal.toFixed(2);
        }
        grandTotal += subtotal;
    });
    const el = document.getElementById('totalReturnAmount');
    if (el) el.innerText = `إجمالي المبلغ المسترد: ${grandTotal.toFixed(2)} ج.م`;
}
function processReturn() {
    const orderId = document.getElementById('return_order_id').value;
    const returnItems = [];
    document.querySelectorAll('.ret-qty').forEach(input => {
        const qty = parseFloat(input.value);
        if (qty > 0) {
            returnItems.push({
                item_id: input.dataset.id,
                quantity: qty
            });
        }
    });
    if (returnItems.length === 0) return alert("حدد الكميات المراد إرجاعها أولاً");
    fetch('save_return_handler.php', {
        method: 'POST',
        headers: { 'Content-Type': 'application/json' },
        body: JSON.stringify({ order_id: orderId, items: returnItems })
    })
    .then(r => r.text())
    .then(res => {
        alert("تمت عملية المرتجع بنجاح وإعادة الأصناف للمخزن ✅");
        showTab('orders');
    });
}
function fetchPurchaseForReturn() {
    const invId = document.getElementById('return_purchase_id').value;
    if (!invId) return alert("من فضلك أدخل رقم فاتورة المشتريات");
    fetch(`get_all_purchases.php`)
    .then(r => r.json())
    .then(allInvoices => {
        const invoice = allInvoices.find(inv => inv.id == invId);
        if (!invoice) {
            alert("فاتورة المشتريات غير موجودة");
            return;
        }
        return fetch(`get_purchase_details.php?inv_id=${invId}`);
    })
    .then(r => {
        if (!r) return;
        return r.json();
    })
    .then(items => {
        if (!items || items.length === 0) return alert("الفاتورة لا تحتوي على أصناف");
        const container = document.getElementById('pReturnDetailsContainer');
        const tbody = document.getElementById('pReturnItemsTableBody');
        container.style.display = 'block';
        tbody.innerHTML = items.map(item => `
            <tr style="border-bottom:1px solid #eee;">
                <td style="padding:10px;">${item.name || item.item_name}</td>
                <td style="padding:10px;">${item.quantity}</td>
                <td style="padding:10px;">${item.cost}</td>
                <td style="padding:10px;">
                    <input type="number" class="p-ret-qty" data-id="${item.item_id}" data-cost="${item.cost}"
                           max="${item.quantity}" min="0" value="0" oninput="calculatePReturnTotal()"
                           style="width:60px; padding:5px;">
                </td>
                <td class="p-ret-subtotal" style="padding:10px; font-weight:bold;">0.00</td>
            </tr>
        `).join('');
    });
}
function calculatePReturnTotal() {
    let grandTotal = 0;
    document.querySelectorAll('.p-ret-qty').forEach(input => {
        const qty = parseFloat(input.value) || 0;
        const cost = parseFloat(input.dataset.cost);
        const subtotal = qty * cost;
        const row = input.closest('tr');
        if (row) {
            const sub = row.querySelector('.p-ret-subtotal');
            if (sub) sub.innerText = subtotal.toFixed(2);
        }
        grandTotal += subtotal;
    });
    const el = document.getElementById('totalPReturnAmount');
    if (el) el.innerText = `إجمالي المبلغ المسترد: ${grandTotal.toFixed(2)} ج.م`;
}
function processPurchaseReturn() {
    const invId = document.getElementById('return_purchase_id').value;
    const returnItems = [];
    document.querySelectorAll('.p-ret-qty').forEach(input => {
        const qty = parseFloat(input.value);
        if (qty > 0) {
            returnItems.push({ item_id: input.dataset.id, quantity: qty });
        }
    });
    if (returnItems.length === 0) return alert("حدد الكميات");
    fetch('save_purchase_return_handler.php', {
        method: 'POST',
        headers: { 'Content-Type': 'application/json' },
        body: JSON.stringify({ invoice_id: invId, items: returnItems })
    })
    .then(r => r.text())
    .then(res => {
        alert("تم المرتجع ونقص الكميات من المخزن ✅");
        showTab('purchase_inv');
    });
}
function showReportTab(reportType) {
    const content = document.getElementById('reportContent');
    if (!content) {
        console.log("Waiting for reportContent to render...");
        setTimeout(() => showReportTab(reportType), 100);
        return;
    }
    document.querySelectorAll('.rep-tab-btn').forEach(btn => btn.classList.remove('active'));
    const activeBtn = document.getElementById('btn_' + reportType);
    if (activeBtn) activeBtn.classList.add('active');
    content.innerHTML = '<p style="text-align:center; padding:20px;">جاري تحميل التقرير...</p>';
    let fileName = '';
    switch (reportType) {
        case 'sales_rep':     fileName = 'rep_sales.php'; break;
        case 'stock_rep':     fileName = 'rep_stock.php'; break;
        case 'purchase_rep':  fileName = 'rep_purchase.php'; break;
        case 'suppliers_rep': fileName = 'rep_suppliers.php'; break;
        case 'top_items':     fileName = 'rep_top_items.php'; break;
        default:
            content.innerHTML = '<p style="text-align:center;">اختر تقريراً لعرضه</p>';
            return;
    }
    fetch(fileName)
    .then(r => {
        if (!r.ok) throw new Error("File not found");
        return r.text();
    })
    .then(html => {
        content.innerHTML = html;
        setTimeout(() => {
            if (reportType === 'stock_rep') loadStockReport();
            if (reportType === 'sales_rep') loadSalesReport();
            if (reportType === 'top_items') loadTopItemsReport();
            if (reportType === 'suppliers_rep') loadSuppliersReport();
            if (reportType === 'purchase_rep') loadPurchaseReport();
        }, 50);
    })
    .catch(err => {
        console.error(err);
        content.innerHTML = `<p style="color:red; text-align:center; padding:20px;">⚠️ خطأ: تعذر تحميل ملف التقرير (${fileName})</p>`;
    });
}
function loadSalesReport() {
    const from = document.getElementById('sales_from').value;
    const to = document.getElementById('sales_to').value;
    const tbody = document.getElementById('salesRepTableBody');
    if (!tbody) return;
    fetch(`get_sales_report_data.php?from=${from}&to=${to}`)
    .then(r => r.json())
    .then(data => {
        let totalSum = 0;
        let ordersCount = 0;
        tbody.innerHTML = data.map(row => {
            totalSum += parseFloat(row.day_total);
            ordersCount += parseInt(row.order_count);
            return `
                <tr style="border-bottom:1px solid #eee;">
                    <td style="padding:10px;">${row.sale_date}</td>
                    <td style="padding:10px;">${row.order_count}</td>
                    <td style="padding:10px; font-weight:bold;">${parseFloat(row.day_total).toFixed(2)} ج.م</td>
                </tr>
            `;
        }).join('');
        const totalEl = document.getElementById('rep_total_sales');
        const countEl = document.getElementById('rep_orders_count');
        if (totalEl) totalEl.innerText = totalSum.toFixed(2) + " ج.م";
        if (countEl) countEl.innerText = ordersCount;
    });
}
function loadTopItemsReport() {
    const limit = document.getElementById('top_items_limit').value;
    const tbody = document.getElementById('topItemsTableBody');
    if (!tbody) return;
    fetch(`get_top_items_data.php?limit=${limit}`)
    .then(r => {
        if (!r.ok) throw new Error("HTTP error " + r.status);
        return r.json();
    })
    .then(data => {
        if (data.error) {
            console.error("SQL Error:", data.error);
            return;
        }
        tbody.innerHTML = data.map((item, index) => `
            <tr style="border-bottom:1px solid #eee;">
                <td style="padding:10px; color:#666;">#${index + 1}</td>
                <td style="padding:10px; font-weight:bold;">${item.item_name}</td>
                <td style="padding:10px;">${item.total_qty} قطعة</td>
                <td style="padding:10px; color:#198754; font-weight:bold;">${item.total_revenue.toFixed(2)} ج.م</td>
            </tr>
        `).join('');
    })
    .catch(err => {
        console.error("Fetch error:", err);
        if (tbody) tbody.innerHTML = `<tr><td colspan="4" style="text-align:center; color:red;">خطأ في جلب البيانات: ${err.message}</td></tr>`;
    });
}
function loadSuppliersReport() {
    const tbody = document.getElementById('suppliersRepTableBody');
    if(!tbody) return;
    fetch('get_suppliers_report_data.php')
    .then(r => r.json())
    .then(data => {
        tbody.innerHTML = data.map(row => `
            <tr style="border-bottom:1px solid #eee;">
                <td style="padding:10px;"><b>${row.supplier_name}</b></td>
                <td style="padding:10px;">${row.bill_count} فاتورة</td>
                <td style="padding:10px; color:#c62828; font-weight:bold;">${parseFloat(row.total_spent).toFixed(2)} ج.م</td>
                <td style="padding:10px; font-size:13px; color:#666;">${row.last_date}</td>
            </tr>
        `).join('');
    });
}
function loadPurchaseReport() {
    const tbody = document.getElementById('purchaseRepTableBody');
    if (!tbody) return;
    fetch('get_all_purchases.php')
    .then(r => r.json())
    .then(data => {
        tbody.innerHTML = data.map(inv => `
            <tr style="border-bottom:1px solid #eee;">
                <td style="padding:10px;"><b>#${inv.id}</b></td>
                <td style="padding:10px;">${inv.created_at}</td>
                <td style="padding:10px; color:#198754; font-weight:bold;">${parseFloat(inv.total_amount).toFixed(2)} ج.م</td>
            </tr>
        `).join('');
    });
}
function loadOrdersToAdmin() {
    fetch('get_orders.php')
    .then(response => response.json())
    .then(data => {
        let html = `
            <div style="padding:20px;">
                <h2 style="margin-bottom:15px;">سجل فواتير المطعم</h2>
                <table border="1" style="width:100%; border-collapse: collapse; text-align:center;">
                    <thead style="background:#eee;">
                        <tr>
                            <th style="padding:10px;">رقم الفاتورة</th>
                            <th style="padding:10px;">الإجمالي</th>
                            <th style="padding:10px;">التاريخ</th>
                            <th style="padding:10px;">إجراءات</th>
                        </tr>
                    </thead>
                    <tbody>`;
        data.forEach(order => {
            html += `
                <tr>
                    <td style="padding:10px;">#${order.id}</td>
                    <td style="padding:10px;">${order.total} ج.م</td>
                    <td style="padding:10px;">${order.created_at}</td>
                    <td style="padding:10px;"><button onclick="printOrder(${order.id})">طباعة</button></td>
                </tr>`;
        });
        html += `</tbody></table></div>`;
        document.getElementById('adminContent').innerHTML = html;
    });
}
let dashboardChart = null;
let doughnutChart = null;
let dashboardInterval = null;
let currentChartDays = 7;

function showDashboard() {
    const adminContent = document.getElementById('adminContent');
    if (dashboardInterval) clearInterval(dashboardInterval);
    adminContent.innerHTML = "<div style='padding:40px; text-align:center;'>🚀 جاري تحضير التقارير الذكية...</div>";
    loadDashboardData();
    dashboardInterval = setInterval(loadDashboardData, 30000);
}

function loadDashboardData() {
    const days = currentChartDays;
    fetch('dashboard_stats.php?days=' + days)
    .then(r => r.json())
    .then(data => {
        renderDashboard(data);
    });
}

function renderDashboard(data) {
    const adminContent = document.getElementById('adminContent');
    const labels = data.chart.map(d => { const p = d.date.split('-'); return p[2] + '/' + p[1]; }).reverse();
    const values = data.chart.map(d => parseFloat(d.total)).reverse();
    const doughnutLabels = data.top_items.map(i => i.name);
    const doughnutValues = data.top_items.map(i => parseInt(i.qty));
    const primary = getComputedStyle(document.documentElement).getPropertyValue('--primary').trim() || '#6c5ce7';
    const todayVal = parseFloat(data.today.replace(/,/g,''));
    const weekAvgVal = parseFloat(data.week_avg.replace(/,/g,''));
    const smartMsg = todayVal > weekAvgVal
        ? '📈 المبيعات اليوم أعلى ' + Math.round((todayVal - weekAvgVal) / (weekAvgVal || 1) * 100) + '% من متوسط الأسبوع'
        : todayVal < weekAvgVal
            ? '📉 المبيعات اليوم أقل ' + Math.round((weekAvgVal - todayVal) / (weekAvgVal || 1) * 100) + '% من متوسط الأسبوع'
            : '📊 المبيعات اليوم مساوية لمتوسط الأسبوع';
    const monthTarget = parseFloat(data.monthly_target);
    const monthTotalVal = parseFloat(data.month_total.replace(/,/g,''));
    const progressPct = Math.min(100, Math.round((monthTotalVal / (monthTarget || 1)) * 100));
    adminContent.innerHTML = `
    <style>
        @keyframes fadeSlideUp { from { opacity:0; transform:translateY(20px); } to { opacity:1; transform:translateY(0); } }
        .dash-card { animation:fadeSlideUp 0.5s ease both; }
        .dash-card:nth-child(1) { animation-delay:0.05s; }
        .dash-card:nth-child(2) { animation-delay:0.1s; }
        .dash-card:nth-child(3) { animation-delay:0.15s; }
        .dash-card:nth-child(4) { animation-delay:0.2s; }
        .dash-card:nth-child(5) { animation-delay:0.25s; }
        .progress-bar-dash { height:12px; background:#eee; border-radius:99px; overflow:hidden; }
        .progress-bar-dash > div { height:100%; border-radius:99px; transition:width 0.8s ease; }
    </style>
    <div style="padding:25px; background:#f4f6fb; min-height:100vh; font-family:'Cairo', sans-serif;">
        <div style="display:flex; justify-content:space-between; align-items:center; margin-bottom:25px; flex-wrap:wrap; gap:10px;">
            <h2 style="margin:0; color:#2d3436; font-weight:800;">🏠 لوحة القيادة</h2>
            <span style="background:#fff; padding:6px 18px; border-radius:20px; font-size:12px; box-shadow:0 2px 8px rgba(0,0,0,0.05); font-weight:600; color:#636e72;">${new Date().toLocaleDateString('ar-EG', {weekday:'long', year:'numeric', month:'long', day:'numeric'})}</span>
        </div>
        <div style="background:linear-gradient(135deg, var(--primary), var(--primary-dark, #4a3cb5)); color:white; padding:12px 20px; border-radius:12px; margin-bottom:20px; display:flex; align-items:center; gap:10px; font-weight:600; font-size:14px;">
            ${smartMsg}
        </div>
        <div style="display:flex; gap:10px; align-items:center; margin-bottom:20px; flex-wrap:wrap;">
            <label style="font-weight:600; color:#555; font-size:13px;">📅 تاريخ:</label>
            <input type="date" id="dashDatePicker" value="${new Date().toISOString().split('T')[0]}" style="padding:6px 12px; border:1px solid #ddd; border-radius:8px; font-family:Cairo;">
            <span id="dashDateSales" style="font-weight:700; color:var(--primary); font-size:14px;"></span>
        </div>
        <div style="display:grid; grid-template-columns: repeat(auto-fit, minmax(180px, 1fr)); gap:16px; margin-bottom:25px;">
            <div class="dash-card" style="background:#fff; padding:20px; border-radius:16px; box-shadow:0 4px 15px rgba(0,0,0,0.04); border-top:4px solid #0d6efd;">
                <small style="color:#888; font-weight:600;">💰 مبيعات اليوم</small>
                <h2 style="margin:6px 0 0; color:#0d6efd; font-weight:800; font-size:24px;">${data.today} <small style="font-size:12px; color:#888;">ج.م</small></h2>
                <span style="font-size:11px; color:${data.growth >=0 ? '#00b894' : '#e17055'}; font-weight:600;">
                    ${data.growth >=0 ? '▲' : '▼'} ${Math.abs(data.growth)}% عن أمس
                </span>
            </div>
            <div class="dash-card" style="background:#fff; padding:20px; border-radius:16px; box-shadow:0 4px 15px rgba(0,0,0,0.04); border-top:4px solid ${primary};">
                <small style="color:#888; font-weight:600;">📅 مبيعات الشهر</small>
                <h2 style="margin:6px 0 0; color:${primary}; font-weight:800; font-size:24px;">${data.month_total} <small style="font-size:12px; color:#888;">ج.م</small></h2>
                <div class="progress-bar-dash" style="margin-top:8px;"><div style="width:${progressPct}%; background:linear-gradient(90deg, ${primary}, ${primary}88);"></div></div>
                <small style="color:#888; font-size:11px;">${progressPct}% من الهدف ${data.monthly_target.toLocaleString()} ج.م</small>
            </div>
            <div class="dash-card" style="background:#fff; padding:20px; border-radius:16px; box-shadow:0 4px 15px rgba(0,0,0,0.04); border-top:4px solid #00b894;">
                <small style="color:#888; font-weight:600;">📋 طلبات اليوم</small>
                <h2 style="margin:6px 0 0; color:#00b894; font-weight:800; font-size:24px;">${data.orders_count}</h2>
                <p style="font-size:11px; color:#888; margin:3px 0 0;">فاتورة</p>
            </div>
            <div class="dash-card" style="background:#fff; padding:20px; border-radius:16px; box-shadow:0 4px 15px rgba(0,0,0,0.04); border-top:4px solid #f59e0b;">
                <small style="color:#888; font-weight:600;">📊 متوسط الفاتورة</small>
                <h2 style="margin:6px 0 0; color:#f59e0b; font-weight:800; font-size:24px;">${data.avg_order} <small style="font-size:12px; color:#888;">ج.م</small></h2>
                <p style="font-size:11px; color:#888; margin:3px 0 0;">لليوم</p>
            </div>
            <div class="dash-card" style="background:#fff; padding:20px; border-radius:16px; box-shadow:0 4px 15px rgba(0,0,0,0.04); border-top:4px solid #e17055;">
                <small style="color:#888; font-weight:600;">🔥 الأكثر مبيعاً</small>
                <h2 style="margin:6px 0 0; color:#e17055; font-weight:800; font-size:22px; white-space:nowrap; overflow:hidden; text-overflow:ellipsis;">${data.top_item}</h2>
                <p style="font-size:11px; color:#888; margin:3px 0 0;">${data.top_item_qty} قطعة اليوم</p>
            </div>
        </div>
        <div style="display:grid; grid-template-columns: 1.4fr 1fr; gap:20px; margin-bottom:20px;">
            <div style="background:#fff; padding:20px; border-radius:16px; box-shadow:0 4px 15px rgba(0,0,0,0.04);">
                <div style="display:flex; justify-content:space-between; align-items:center; margin-bottom:15px;">
                    <h4 style="margin:0; color:#2d3436;">📈 تحليل المبيعات</h4>
                    <div style="display:flex; gap:6px;">
                        <button onclick="switchChartDays(7)" style="padding:4px 12px; border:1px solid #ddd; border-radius:6px; background:${currentChartDays===7?'var(--primary)':'#fff'}; color:${currentChartDays===7?'#fff':'#333'}; cursor:pointer; font-size:12px; font-family:Cairo;">7 أيام</button>
                        <button onclick="switchChartDays(30)" style="padding:4px 12px; border:1px solid #ddd; border-radius:6px; background:${currentChartDays===30?'var(--primary)':'#fff'}; color:${currentChartDays===30?'#fff':'#333'}; cursor:pointer; font-size:12px; font-family:Cairo;">30 يوم</button>
                    </div>
                </div>
                <div style="position:relative; height:220px;"><canvas id="salesChart"></canvas></div>
            </div>
            <div style="background:#fff; padding:20px; border-radius:16px; box-shadow:0 4px 15px rgba(0,0,0,0.04);">
                <h4 style="margin:0 0 15px; color:#2d3436;">🍕 الأكثر مبيعاً (آخر 7 أيام)</h4>
                <div style="position:relative; height:220px;"><canvas id="doughnutChart"></canvas></div>
            </div>
        </div>
        <div style="display:grid; grid-template-columns: 1.4fr 1fr; gap:20px;">
            <div style="background:#fff; padding:20px; border-radius:16px; box-shadow:0 4px 15px rgba(0,0,0,0.04);">
                <h4 style="margin:0 0 15px; color:#2d3436;">🕒 آخر 5 عمليات</h4>
                <div style="display:flex; flex-direction:column; gap:8px;">
                    ${data.recent.length > 0 ? data.recent.map(o => `
                        <div style="display:flex; justify-content:space-between; align-items:center; padding:8px 12px; background:#f8f9fa; border-radius:10px;">
                            <span style="font-weight:700; color:#636e72;">#${o.id}</span>
                            <span style="font-weight:800; color:#00b894;">${parseFloat(o.total).toFixed(2)} ج.م</span>
                            <span style="font-size:12px; color:#b2bec3;">${o.time}</span>
                        </div>
                    `).join('') : '<p style="text-align:center; color:#b2bec3; padding:10px;">لا توجد عمليات اليوم</p>'}
                </div>
            </div>
            <div style="background:#fff; padding:20px; border-radius:16px; box-shadow:0 4px 15px rgba(0,0,0,0.04);">
                <h4 style="margin:0 0 15px; color:#e17055;">⚠️ المخزون المنخفض</h4>
                ${data.low_stock.length > 0 ? `
                <table style="width:100%; border-collapse:collapse; font-size:13px;">
                    <thead><tr style="border-bottom:2px solid #fee;"><th style="padding:6px; text-align:right;">الصنف</th><th style="padding:6px; text-align:center;">الكمية</th></tr></thead>
                    <tbody>
                    ${data.low_stock.map(i => `
                        <tr style="border-bottom:1px solid #f0f0f0;">
                            <td style="padding:6px; font-weight:600;">${i.name}</td>
                            <td style="padding:6px; text-align:center; color:#e17055; font-weight:800;">${i.stock_quantity}</td>
                        </tr>
                    `).join('')}
                    </tbody>
                </table>` : '<p style="text-align:center; color:#00b894; padding:10px;">✅ المخزون آمن</p>'}
            </div>
        </div>
    </div>`;
    setTimeout(() => {
        const ctx = document.getElementById('salesChart');
        if (ctx) {
            if (dashboardChart) dashboardChart.destroy();
            dashboardChart = new Chart(ctx, {
                type: 'line',
                data: {
                    labels: labels,
                    datasets: [{
                        label: 'المبيعات (ج.م)',
                        data: values,
                        borderColor: primary,
                        backgroundColor: primary + '20',
                        fill: true,
                        tension: 0.4,
                        pointBackgroundColor: primary,
                        pointBorderColor: '#fff',
                        pointBorderWidth: 2,
                        pointRadius: 5,
                        pointHoverRadius: 7,
                        borderWidth: 3
                    }]
                },
                options: {
                    responsive: true,
                    maintainAspectRatio: false,
                    plugins: {
                        legend: { display: false },
                        tooltip: { rtl: true, callbacks: { label: ctx => ctx.parsed.y.toFixed(2) + ' ج.م' } }
                    },
                    scales: {
                        y: { beginAtZero: true, grid: { color: '#f0f0f0' }, ticks: { font: { family: 'Cairo' } } },
                        x: { grid: { display: false }, ticks: { font: { family: 'Cairo' } } }
                    }
                }
            });
        }
        const dctx = document.getElementById('doughnutChart');
        if (dctx) {
            if (doughnutChart) doughnutChart.destroy();
            const colors = [primary, '#0d6efd', '#00b894', '#f59e0b', '#e17055'];
            doughnutChart = new Chart(dctx, {
                type: 'doughnut',
                data: {
                    labels: doughnutLabels,
                    datasets: [{
                        data: doughnutValues,
                        backgroundColor: colors,
                        borderWidth: 2,
                        borderColor: '#fff'
                    }]
                },
                options: {
                    responsive: true,
                    maintainAspectRatio: false,
                    plugins: {
                        legend: { position: 'bottom', labels: { font: { family: 'Cairo', size: 11 }, padding: 8 } }
                    }
                }
            });
        }
        checkLowStockAndAlert(data.low_stock);
    }, 100);
    document.getElementById('dashDatePicker').addEventListener('change', function() {
        fetch('dashboard_stats.php?date=' + this.value)
        .then(r => r.json())
        .then(d => {
            const el = document.getElementById('dashDateSales');
            if (d.date_sales !== null) {
                el.innerText = '💵 مبيعات ' + this.value + ': ' + parseFloat(d.date_sales).toFixed(2) + ' ج.م';
            } else {
                el.innerText = '';
            }
        });
    });
    const pickerEl = document.getElementById('dashDatePicker');
    if (pickerEl) pickerEl.dispatchEvent(new Event('change'));
}

function switchChartDays(days) {
    currentChartDays = days;
    loadDashboardData();
}

function checkLowStockAndAlert(lowStock) {
    const alert = document.getElementById('lowStockAlert');
    const msg = document.getElementById('lowStockMessage');
    if (alert && lowStock.length > 0) {
        msg.innerText = '⚠️ تنبيه: يوجد ' + lowStock.length + ' أصناف منخفضة المخزون (أقل من 5 وحدات)';
        alert.classList.add('show');
    }
}
function saveOrder() {
    if (Object.keys(cart).length === 0) return alert("السلة فارغة!");
    const isTaxApplied = document.getElementById('apply_tax') ? document.getElementById('apply_tax').checked : false;
    const paymentMethod = document.getElementById('payment_method') ? document.getElementById('payment_method').value : 'cash';
    const shouldPrint = document.getElementById('auto_print') ? document.getElementById('auto_print').checked : false;
    let sub = 0;
    const items = [];
    for (let name in cart) {
        const item = cart[name];
        const total = item.price * item.qty;
        sub += total;
        items.push({ id: item.id, name: name, qty: item.qty, price: item.price });
    }
    const tax = isTaxApplied ? sub * 0.14 : 0;
    const finalTotal = sub + tax;
    const orderData = {
        cart: items,
        total: finalTotal,
        subtotal: sub,
        tax: tax,
        payment_method: paymentMethod
    };
    fetch('save_order.php', {
        method: 'POST',
        headers: { 'Content-Type': 'application/json' },
        body: JSON.stringify(orderData)
    })
    .then(r => r.json())
    .then(res => {
        if (res.success) {
            alert("تمت عملية البيع بنجاح!");
            if (shouldPrint) {
                printReceipt(res.order_id);
            }
            cart = {};
            updateCart();
        } else {
            alert("خطأ في حفظ الفاتورة");
        }
    })
    .catch(err => {
        console.error("Save order error:", err);
        alert("حدث خطأ في الاتصال");
    });
}
function loadPosItems(categoryId = null) {
    fetch('get_items_json.php')
    .then(r => r.json())
    .then(items => {
        let filteredItems = categoryId ? items.filter(i => i.category_id == categoryId) : items;
        let html = filteredItems.map(item => `
            <div class="item-card" onclick='addToCart("${item.name}", ${item.price}, ${item.id})'>
                <h4>${item.name}</h4>
                <span>${item.price} ج.م</span>
            </div>
        `).join('');
        document.getElementById('itemsContainer').innerHTML = html;
    });
}
function printReceipt(orderId) {
    const printWindow = window.open(`print_order.php?id=${orderId}`, '_blank', 'width=300,height=600');
    if (printWindow) printWindow.focus();
}
function switchSettingsTab(type, event) {
    const editSec = document.getElementById('edit_store_section');
    const addSec = document.getElementById('add_store_section');
    if(editSec && addSec) {
        editSec.style.display = (type === 'edit') ? 'block' : 'none';
        addSec.style.display = (type === 'add') ? 'block' : 'none';
    }
    if (event && event.currentTarget) {
        document.querySelectorAll('.tab-btn').forEach(b => b.classList.remove('active'));
        event.currentTarget.classList.add('active');
    }
}
function loadUsersList() {
    const tbody = document.getElementById('userTableBody');
    if (!tbody) {
        setTimeout(loadUsersList, 100);
        return;
    }
    fetch('manage_users_handler.php?action=fetch')
    .then(r => r.json())
    .then(data => {
        tbody.innerHTML = data.map(u => `
            <tr style="border-bottom:1px solid #eee;">
                <td style="padding:12px;"><b>${u.full_name}</b></td>
                <td style="padding:12px;">${u.username}</td>
                <td style="padding:12px;">
                    <span style="padding:3px 8px; border-radius:10px; font-size:12px; background:${u.role === 'admin' ? '#ffd700' : '#eee'}">
                        ${u.role}
                    </span>
                </td>
                <td style="padding:12px; text-align:center;">
                    <button onclick='editUser(${JSON.stringify(u).replace(/'/g, "&#39;")})' style="border:none; background:none; cursor:pointer; font-size:18px;">✏️</button>
                    <button onclick="deleteUser(${u.id})" style="border:none; background:none; color:red; cursor:pointer; font-size:18px;">🗑️</button>
                </td>
            </tr>
        `).join('');
        setTimeout(() => setupPagination('usersTable', 10), 50);
    })
    .catch(err => console.error("Error loading users:", err));
}
function saveUser() {
    const id = document.getElementById('user_id').value;
    const formData = new FormData();
    formData.append('id', id);
    formData.append('full_name', document.getElementById('u_fullname').value);
    formData.append('username', document.getElementById('u_username').value);
    formData.append('password', document.getElementById('u_password').value);
    formData.append('role', document.getElementById('u_role').value);
    fetch('manage_users_handler.php?action=save', { method: 'POST', body: formData })
    .then(r => r.text())
    .then(res => {
        alert("تم حفظ بيانات المستخدم");
        document.getElementById('userForm').reset();
        document.getElementById('user_id').value = '';
        loadUsersList();
    });
}
function editUser(u) {
    document.getElementById('user_id').value = u.id;
    document.getElementById('u_fullname').value = u.full_name;
    document.getElementById('u_username').value = u.username;
    document.getElementById('u_role').value = u.role;
    document.getElementById('u_password').placeholder = "اتركها فارغة لعدم التغيير";
}
function checkout() {
    const cartItems = document.getElementById('cartItems');
    if (!cartItems) return;
    const items = [];
    let total = 0;
    cartItems.querySelectorAll('.cart-item').forEach(el => {
        const id = el.dataset.id;
        const name = el.dataset.name;
        const price = parseFloat(el.dataset.price);
        const qty = parseInt(el.dataset.qty);
        if (id && qty > 0) {
            items.push({ id: parseInt(id), name: name, qty: qty, price: price });
            total += price * qty;
        }
    });
    if (items.length === 0) return alert("السلة فارغة!");
    fetch('save_order.php', {
        method: 'POST',
        headers: { 'Content-Type': 'application/json' },
        body: JSON.stringify({ cart: items, total: total, subtotal: total, tax: 0, payment_method: currentMethod || 'cash' })
    })
    .then(r => r.json())
    .then(res => {
        if(res.success) {
            if (document.getElementById('printCheck') && document.getElementById('printCheck').checked) {
                window.open('print_order.php?id=' + res.order_id, '_blank', 'width=400,height=600');
            }
            alert("تم حفظ الفاتورة بنجاح ✅");
            cart = [];
            updateUI();
        } else {
            alert("حدث خطأ أثناء الحفظ");
        }
    })
    .catch(err => {
        console.error("Checkout error:", err);
        alert("حدث خطأ في الاتصال");
    });
}
function updateClock() {
    let now = new Date();
    let str = now.toLocaleDateString('ar-EG', {weekday:'long', day:'numeric', month:'long'}) + " | " + now.toLocaleTimeString('en-GB');
    if(document.getElementById('clockPOS')) document.getElementById('clockPOS').innerText = str;
    if(document.getElementById('clockAdmin')) document.getElementById('clockAdmin').innerText = str;
}
function changeTheme(color) {
    const themeColorMap = {
        '#6c5ce7': { light: '#a29bfe', dark: '#4a3cb5' },
        '#0d6efd': { light: '#6ea8fe', dark: '#084298' },
        '#10b981': { light: '#34d399', dark: '#047857' },
        '#f59e0b': { light: '#fbbf24', dark: '#b45309' },
        '#ef4444': { light: '#f87171', dark: '#b91c1c' }
    };
    const t = themeColorMap[color] || { light: color, dark: color };
    document.documentElement.style.setProperty('--primary', color);
    document.documentElement.style.setProperty('--primary-light', t.light);
    document.documentElement.style.setProperty('--primary-dark', t.dark);
    localStorage.setItem('theme_color', JSON.stringify({ primary: color, light: t.light, dark: t.dark }));
    const panel = document.getElementById('themePanel');
    if (panel) panel.style.display = 'none';
}
function toggleThemePanel(event) {
    if (event) event.stopPropagation();
    const panel = document.getElementById('themePanel');
    if (panel) {
        panel.style.display = (panel.style.display === 'block') ? 'none' : 'block';
    }
}
function toggleSidebar() {
    const sidebar = document.getElementById('sidebar');
    if (sidebar) {
        sidebar.classList.toggle('active');
    }
}
function printOrder(orderId) {
    const printWindow = window.open(`print_order.php?id=${orderId}`, '_blank', 'width=400,height=600');
    printWindow.onload = function() {
        printWindow.print();
    };
}

function deleteData(type, id) {
    if (!confirm("هل أنت متأكد من الحذف؟")) return;
    fetch(`delete_entry.php?type=${type}&id=${id}`, { method: 'POST' })
    .then(r => r.json())
    .then(res => {
        if (res.success) {
            alert("تم الحذف بنجاح");
            if (type === 'item') loadItemsData();
            else if (type === 'category') loadCategoriesList();
            else if (type === 'supplier') loadSuppliersList();
            else if (type === 'order') loadOrders();
        } else {
            alert("خطأ: " + (res.message || 'فشل الحذف'));
        }
    })
    .catch(err => alert("خطأ في الاتصال"));
}
function deleteUser(id) {
    if (!confirm("هل أنت متأكد من حذف هذا المستخدم؟")) return;
    fetch(`delete_entry.php?type=user&id=${id}`, { method: 'POST' })
    .then(r => r.json())
    .then(res => {
        if (res.success) {
            alert("تم حذف المستخدم");
            loadUsersList();
        }
    });
}
function editItem(item) {
    document.getElementById('item_id').value = item.id || '';
    document.getElementById('item_name').value = item.name || '';
    document.getElementById('item_price').value = item.price || '';
    document.getElementById('item_stock').value = item.stock_quantity || 0;
    if (document.getElementById('is_raw')) document.getElementById('is_raw').checked = item.is_raw == 1;
    if (document.getElementById('category_id')) {
        const sel = document.getElementById('category_id');
        for (let opt of sel.options) {
            if (opt.value == item.category_id) { opt.selected = true; break; }
        }
    }
    const preview = document.getElementById('previewImg');
    const txt = document.getElementById('previewTxt');
    if (preview && item.image && item.image !== 'null') {
        preview.src = 'uploads/' + item.image;
        preview.style.display = 'block';
        if (txt) txt.style.display = 'none';
    }
    document.getElementById('item_name').focus();
}
function saveItem() {
    const formData = new FormData();
    formData.append('item_id', document.getElementById('item_id').value);
    formData.append('name', document.getElementById('item_name').value);
    formData.append('price', document.getElementById('item_price').value);
    formData.append('category_id', document.getElementById('category_id').value);
    formData.append('is_raw', document.getElementById('is_raw').checked ? '1' : '0');
    formData.append('stock_quantity', document.getElementById('item_stock').value || 0);
    const fileInput = document.getElementById('item_image');
    if (fileInput && fileInput.files[0]) {
        formData.append('image', fileInput.files[0]);
    }
    fetch('save_item.php', { method: 'POST', body: formData })
    .then(r => r.text())
    .then(res => {
        alert(res);
        document.getElementById('itemForm').reset();
        document.getElementById('item_id').value = '';
        document.getElementById('previewImg').style.display = 'none';
        document.getElementById('previewTxt').style.display = 'block';
        loadItemsData();
    });
}
function previewImage(input) {
    const preview = document.getElementById('previewImg');
    const txt = document.getElementById('previewTxt');
    if (input.files && input.files[0]) {
        const reader = new FileReader();
        reader.onload = function(e) {
            preview.src = e.target.result;
            preview.style.display = 'block';
            if (txt) txt.style.display = 'none';
        };
        reader.readAsDataURL(input.files[0]);
    }
}
function loadStockReport() {
    fetch('get_items.php')
    .then(r => r.json())
    .then(data => {
        const tbody = document.getElementById('stockRepBody');
        if (!tbody) return;
        const lowStock = data.filter(i => i.stock_quantity <= 10);
        tbody.innerHTML = lowStock.map(i => `
            <tr>
                <td style="padding:10px; border:1px solid #eee;">${i.name}</td>
                <td style="padding:10px; border:1px solid #eee; color:red; font-weight:bold;">${i.stock_quantity}</td>
                <td style="padding:10px; border:1px solid #eee;">⚠️ يحتاج طلب</td>
            </tr>
        `).join('');
    });
}

function setupPagination(tableId, rowsPerPage) {
    const table = document.getElementById(tableId);
    if (!table) return;
    const rows = table.querySelectorAll('tbody tr');
    const totalPages = Math.ceil(rows.length / rowsPerPage);
    let currentPage = 1;
    const container = table.parentElement;
    let pagDiv = container.querySelector('.pagination-bar');
    if (!pagDiv) {
        pagDiv = document.createElement('div');
        pagDiv.className = 'pagination-bar';
        pagDiv.style.cssText = 'display:flex; justify-content:center; align-items:center; gap:8px; margin-top:15px; font-family:Cairo;';
        container.appendChild(pagDiv);
    }
    function showPage(page) {
        currentPage = page;
        rows.forEach((r, i) => {
            r.style.display = (i >= (page-1)*rowsPerPage && i < page*rowsPerPage) ? '' : 'none';
        });
        buildPaginationUI();
    }
    function buildPaginationUI() {
        pagDiv.innerHTML = '';
        if (totalPages <= 1) return;
        if (currentPage > 1) {
            const prev = document.createElement('button');
            prev.innerHTML = '‹';
            prev.onclick = () => showPage(currentPage - 1);
            prev.style.cssText = 'padding:6px 12px; border:1px solid #ddd; border-radius:6px; background:#fff; cursor:pointer; font-weight:700;';
            pagDiv.appendChild(prev);
        }
        for (let i = 1; i <= totalPages; i++) {
            const btn = document.createElement('button');
            btn.innerText = i;
            btn.onclick = () => showPage(i);
            btn.style.cssText = `padding:6px 12px; border:1px solid ${i === currentPage ? 'var(--primary)' : '#ddd'}; border-radius:6px; background:${i === currentPage ? 'var(--primary)' : '#fff'}; color:${i === currentPage ? '#fff' : '#333'}; cursor:pointer; font-weight:700;`;
            pagDiv.appendChild(btn);
        }
        if (currentPage < totalPages) {
            const next = document.createElement('button');
            next.innerHTML = '›';
            next.onclick = () => showPage(currentPage + 1);
            next.style.cssText = 'padding:6px 12px; border:1px solid #ddd; border-radius:6px; background:#fff; cursor:pointer; font-weight:700;';
            pagDiv.appendChild(next);
        }
    }
    showPage(1);
    return { showPage, refresh: () => { showPage(currentPage); } };
}

function filterTable(tableId, query) {
    const table = document.getElementById(tableId);
    if (!table) return;
    const rows = table.querySelectorAll('tbody tr');
    const q = query.toLowerCase();
    rows.forEach(row => {
        const text = row.textContent.toLowerCase();
        row.dataset._hidden = q && !text.includes(q) ? '1' : '0';
        row.style.display = row.dataset._hidden === '1' ? 'none' : '';
    });
    const pagBar = table.parentElement.querySelector('.pagination-bar');
    if (pagBar) {
        const visible = [...rows].filter(r => r.dataset._hidden !== '1');
        const totalPages = Math.ceil(visible.length / 10);
        if (totalPages <= 1) pagBar.style.display = 'none';
        else pagBar.style.display = 'flex';
    }
}

document.addEventListener("DOMContentLoaded", function() {
    setInterval(updateClock, 1000);
    updateClock();
    const saved = localStorage.getItem('theme_color');
    if (saved) {
        try { const t = JSON.parse(saved); document.documentElement.style.setProperty('--primary', t.primary); document.documentElement.style.setProperty('--primary-light', t.light); document.documentElement.style.setProperty('--primary-dark', t.dark); } catch(e) {}
    }
});

window.addEventListener('click', function(event) {
    const panel = document.getElementById('themePanel');
    if (panel && panel.style.display === 'block') {
        if (!panel.contains(event.target) && !event.target.closest('.theme-btn')) {
            panel.style.display = 'none';
        }
    }
    const sidebar = document.getElementById('sidebar');
    const toggleBtn = document.querySelector('.menu-toggle');
    if (window.innerWidth <= 768 && sidebar && sidebar.classList.contains('active')) {
        if (!sidebar.contains(event.target) && toggleBtn && !toggleBtn.contains(event.target)) {
            sidebar.classList.remove('active');
        }
    }
});
