<?php
include 'db.php';
require_once 'auth_guard.php';
require_login();
$edit_id = intval($_GET['id'] ?? 1);
$res = mysqli_query($conn, "SELECT * FROM restaurant_settings WHERE id=$edit_id");
$settings = mysqli_fetch_assoc($res);
if (!$settings) {
    $settings = ['id'=>1, 'res_name'=>'', 'store_code'=>'', 'logo'=>'', 'email'=>'', 'phone'=>'', 'address'=>'', 'city'=>'', 'header_note'=>'', 'footer_note'=>''];
}
?>

<style>
    .settings-wrapper { padding: 10px; }
    .tabs-nav { display: flex; gap: 10px; margin-bottom: 20px; border-bottom: 2px solid #eee; padding-bottom: 10px; }
    .tab-btn { padding: 10px 20px; border-radius: 10px; cursor: pointer; font-weight: 700; background: #f8f9fa; border: 1px solid #ddd; transition: 0.3s; }
    .tab-btn.active { background: var(--primary); color: white; border-color: var(--primary); }
    
    .settings-card { background: #fff; padding: 25px; border-radius: 15px; box-shadow: 0 4px 20px rgba(0,0,0,0.05); }
    .alert-banner { background: #fff3cd; color: #856404; padding: 15px; border-radius: 10px; border-right: 5px solid #ffc107; margin-bottom: 20px; font-weight: 700; }
    
    .form-grid { display: grid; grid-template-columns: 1fr 1fr; gap: 20px; }
    .full-width { grid-column: span 2; }
    
    .field-group label { display: block; margin-bottom: 8px; font-weight: 600; color: #555; }
    .input-style { width: 100%; padding: 12px; border: 1px solid #e2e8f0; border-radius: 10px; font-family: 'Cairo'; }
    
    .logo-preview-area { display: flex; align-items: center; gap: 20px; background: #fcfcfc; padding: 15px; border-radius: 12px; border: 1px dashed #cbd5e1; }
    .preview-box { width: 120px; height: 120px; background: #fff; border-radius: 10px; display: flex; align-items: center; justify-content: center; overflow: hidden; border: 1px solid #eee; }
    #liveLogoPreview { max-width: 100%; max-height: 100%; display: none; }
    
    .save-btn { background: var(--primary); color: #fff; border: none; padding: 15px 35px; border-radius: 12px; cursor: pointer; font-weight: 800; font-size: 16px; margin-top: 10px; }
</style>

<div class="settings-wrapper">
    <div class="tabs-nav">
        <div class="tab-btn active" onclick="switchSettingsTab('edit')">📦 مخازن (تعديل الحالي)</div>
        <div class="tab-btn" onclick="switchSettingsTab('add')">➕ إضافة مخزن جديد</div>
    </div>

    <div id="edit_store_section" class="settings-card">
        <div class="alert-banner">⚠️ يرجى تحديث المعلومات أدناه لضمان ظهور بيانات المطعم بشكل صحيح في الفواتير والنظام.</div>
        
        <form id="settingsForm" enctype="multipart/form-data">
            <div class="form-grid">
                <div class="field-group">
                    <label>اسم المطعم</label>
                    <input type="text" name="res_name" class="input-style" value="<?php echo htmlspecialchars($settings['res_name'] ?? 'مطعم زينب'); ?>">
                </div>
                <div class="field-group">
                    <label>كود المخزن</label>
                    <input type="text" name="store_code" class="input-style" value="<?php echo htmlspecialchars($settings['store_code'] ?? ''); ?>" placeholder="مثال: WH-01">
                </div>

                <div class="field-group full-width">
                    <label>شعار المطعم (اللوجو)</label>
                    <div class="logo-preview-area">
                        <div style="flex:1">
                            <input type="file" id="logoInput" name="logo" class="input-style" accept="image/*" onchange="previewLogo(event)">
                            <small style="color: #64748b; margin-top: 5px; display: block;">المقاس المفضل: 200x200 بكسل</small>
                        </div>
                        <div class="preview-box">
                            <span id="previewText" style="font-size: 10px; color: #94a3b8;">المعاينة</span>
                            <img id="liveLogoPreview" src="">
                        </div>
                    </div>
                </div>

                <div class="field-group"><label>البريد الإلكتروني</label><input type="email" name="email" class="input-style" value="<?php echo htmlspecialchars($settings['email'] ?? ''); ?>"></div>
                <div class="field-group"><label>الهاتف</label><input type="text" name="phone" class="input-style" value="<?php echo htmlspecialchars($settings['phone'] ?? ''); ?>"></div>
                <div class="field-group"><label>العنوان</label><input type="text" name="address" class="input-style" value="<?php echo htmlspecialchars($settings['address'] ?? ''); ?>"></div>
                <div class="field-group"><label>المدينة / المحافظة</label><input type="text" name="city" class="input-style" value="<?php echo htmlspecialchars($settings['city'] ?? ''); ?>"></div>

                <div class="field-group full-width">
                    <label>نص يظهر أعلى الفاتورة</label>
                    <textarea name="header_note" class="input-style" rows="2"><?php echo htmlspecialchars($settings['header_note'] ?? ''); ?></textarea>
                </div>
                <div class="field-group full-width">
                    <label>نص يظهر أسفل الفاتورة</label>
                    <textarea name="footer_note" class="input-style" rows="2"><?php echo htmlspecialchars($settings['footer_note'] ?? ''); ?></textarea>
                </div>
            </div>
            <button type="button" class="save-btn" onclick="saveSettings()">💾 تعديل المخزن</button>
        </form>
    </div>

    <div id="add_store_section" class="settings-card" style="display:none;">
        <h3>إضافة مخزن أو فرع جديد</h3>
        <p style="color:#666">قم بتعبئة البيانات لإنشاء سجل مخزن جديد في النظام.</p>
        </div>
</div>

