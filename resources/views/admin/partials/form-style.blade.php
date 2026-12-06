<style>
/* ════════════════════════════════════════════════════════════════
   UNIFIED FORM LAYOUT — shared across all create / edit pages
════════════════════════════════════════════════════════════════ */

/* ── Page shell ── */
.form-page-header {
  display        : flex;
  align-items    : center;
  justify-content: space-between;
  flex-wrap      : wrap;
  gap            : 16px;
  margin-bottom  : 32px;
  padding-bottom : 20px;
  border-bottom  : 1px solid var(--border-color);
}
.form-page-title {
  display    : flex;
  align-items: center;
  gap        : 14px;
}
.form-page-icon {
  width         : 52px;
  height        : 52px;
  border-radius : 16px;
  display       : flex;
  align-items   : center;
  justify-content: center;
  font-size     : 22px;
  color         : #fff;
  flex-shrink   : 0;
}
.form-page-title h2 {
  font-size    : 26px;
  font-weight  : 800;
  color        : var(--text-main);
  margin       : 0 0 3px;
  letter-spacing: -.3px;
}
.form-page-title p {
  font-size  : 13px;
  color      : var(--text-muted);
  margin     : 0;
}
.btn-back {
  display    : inline-flex;
  align-items: center;
  gap        : 8px;
  background : var(--page-btn-bg);
  color      : var(--text-main) !important;
  border     : 1px solid var(--border-color);
  border-radius: 12px;
  padding    : 10px 18px;
  font-size  : 13.5px;
  font-weight: 600;
  text-decoration: none;
  transition : .2s;
}
.btn-back:hover { background: rgba(255,255,255,.12); color: var(--text-main); transform: translateX(-2px); }

/* ── Form card sections ── */
.form-section {
  background    : var(--bg-table);
  border        : 1px solid var(--border-color);
  border-radius : 20px;
  margin-bottom : 20px;
  overflow      : hidden;
}
.form-section-head {
  display    : flex;
  align-items: center;
  gap        : 12px;
  padding    : 16px 22px;
  background : rgba(255,255,255,.03);
  border-bottom: 1px solid var(--border-color);
}
.form-section-icon {
  width         : 34px;
  height        : 34px;
  border-radius : 10px;
  display       : flex;
  align-items   : center;
  justify-content: center;
  font-size     : 15px;
  color         : #fff;
  flex-shrink   : 0;
}
.form-section-title {
  font-size  : 14px;
  font-weight: 700;
  color      : var(--text-main);
  letter-spacing: .1px;
}
.form-section-body {
  padding: 24px 22px;
}

/* ── Field groups ── */
.form-field {
  margin-bottom: 6px;
}
.form-field label {
  font-size  : 12.5px;
  font-weight: 700;
  color      : var(--text-muted);
  text-transform: uppercase;
  letter-spacing: .5px;
  margin-bottom: 7px;
  display    : flex;
  align-items: center;
  gap        : 6px;
}
.form-field label .req { color: #f87171; font-size: 13px; }
.form-field label .opt { color: #64748b; font-size: 11px; font-weight: 400; text-transform: none; letter-spacing: 0; }
.form-field .form-control,
.form-field .form-select {
  height       : 48px;
  border-radius: 12px;
  font-size    : 14px;
}
.form-field textarea.form-control { height: auto; }
.form-field .field-hint {
  font-size  : 11.5px;
  color      : #64748b;
  margin-top : 5px;
  display    : flex;
  align-items: center;
  gap        : 5px;
}

/* ── Input with icon ── */
.input-icon-wrap {
  position: relative;
}
.input-icon-wrap .f-icon {
  position : absolute;
  left     : 14px;
  top      : 50%;
  transform: translateY(-50%);
  color    : #64748b;
  font-size: 14px;
  pointer-events: none;
  z-index  : 1;
}
.input-icon-wrap .form-control,
.input-icon-wrap .form-select { padding-left: 40px; }
.input-icon-wrap .pw-eye {
  position  : absolute;
  right     : 12px;
  top       : 50%;
  transform : translateY(-50%);
  background: none;
  border    : none;
  color     : #64748b;
  cursor    : pointer;
  font-size : 14px;
  transition: color .2s;
  z-index   : 2;
}
.input-icon-wrap .pw-eye:hover { color: #14b8a6; }

/* ── Avatar upload ── */
.avatar-upload {
  display    : flex;
  align-items: center;
  gap        : 20px;
  flex-wrap  : wrap;
}
.avatar-preview {
  width        : 90px;
  height       : 90px;
  border-radius: 50%;
  object-fit   : cover;
  border       : 3px solid rgba(20,184,166,.4);
  background   : #1e293b;
  flex-shrink  : 0;
}
.avatar-upload-info {
  flex: 1;
}
.avatar-upload-info .upload-btn-label {
  display       : inline-flex;
  align-items   : center;
  gap           : 8px;
  background    : rgba(20,184,166,.1);
  border        : 1.5px dashed rgba(20,184,166,.4);
  border-radius : 12px;
  padding       : 10px 18px;
  font-size     : 13px;
  font-weight   : 600;
  color         : #14b8a6;
  cursor        : pointer;
  transition    : .2s;
}
.avatar-upload-info .upload-btn-label:hover { background: rgba(20,184,166,.18); border-color: #14b8a6; }
.avatar-upload-info input[type="file"] { display: none; }

/* ── Role / select badge ── */
.role-options {
  display: flex;
  gap    : 12px;
  flex-wrap: wrap;
}
.role-option {
  flex       : 1;
  min-width  : 120px;
  border     : 2px solid var(--border-color);
  border-radius: 14px;
  padding    : 14px 18px;
  cursor     : pointer;
  transition : .2s;
  display    : flex;
  align-items: center;
  gap        : 12px;
  background : transparent;
}
.role-option:hover { border-color: rgba(20,184,166,.5); background: rgba(20,184,166,.05); }
.role-option input { display: none; }
.role-option.selected { border-color: #14b8a6; background: rgba(20,184,166,.1); }
.role-icon {
  width         : 38px;
  height        : 38px;
  border-radius : 10px;
  display       : flex;
  align-items   : center;
  justify-content: center;
  font-size     : 17px;
  color         : #fff;
  flex-shrink   : 0;
}
.role-label    { font-size: 14px; font-weight: 700; color: var(--text-main); }
.role-sublabel { font-size: 11px; color: var(--text-muted); margin-top: 1px; }

/* ── Form footer ── */
.form-footer {
  display    : flex;
  align-items: center;
  gap        : 12px;
  flex-wrap  : wrap;
  padding    : 22px 24px;
  background : rgba(255,255,255,.02);
  border-top : 1px solid var(--border-color);
  border-radius: 0 0 20px 20px;
  margin-top : 4px;
}
.btn-save {
  display    : inline-flex;
  align-items: center;
  gap        : 8px;
  background : linear-gradient(135deg, #14b8a6, #0f766e);
  color      : #fff !important;
  border     : none;
  border-radius: 12px;
  padding    : 12px 28px;
  font-size  : 14.5px;
  font-weight: 700;
  cursor     : pointer;
  transition : .25s;
  box-shadow : 0 4px 14px rgba(20,184,166,.35);
  text-decoration: none;
}
.btn-save:hover { transform: translateY(-2px); box-shadow: 0 8px 22px rgba(20,184,166,.5); color: #fff; }
.btn-cancel-form {
  display    : inline-flex;
  align-items: center;
  gap        : 8px;
  background : transparent;
  color      : var(--text-muted) !important;
  border     : 1px solid var(--border-color);
  border-radius: 12px;
  padding    : 12px 22px;
  font-size  : 14px;
  font-weight: 600;
  text-decoration: none;
  transition : .2s;
}
.btn-cancel-form:hover { background: rgba(255,255,255,.06); color: var(--text-main) !important; }
.form-footer-note {
  margin-left: auto;
  font-size  : 12px;
  color      : #64748b;
}

input[type="password"]::-ms-reveal,
input[type="password"]::-ms-clear,
input[type="password"]::-webkit-contacts-auto-fill-button,
input[type="password"]::-webkit-credentials-auto-fill-button { display:none!important; }
</style>
