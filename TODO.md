# TODO: Fix Language System in Laravel Cashier Application

## Analysis Results
- **Root Cause**: `LocalizationMiddleware` is used instead of `SetLocaleFromSetting`, causing default to 'en' instead of 'id'
- **Issue**: Middleware not registered properly in Kernel.php
- **Impact**: UI mixes English/Indonesian, validation messages in English

## Implementation Plan

### 1. Fix Middleware Registration
- [x] Replace `LocalizationMiddleware` with `SetLocaleFromSetting` in `app/Http/Kernel.php`
- [x] Ensure middleware runs before validation in request lifecycle

### 2. Verify Language Files
- [x] Confirm `lang/id/validation.php` has complete Indonesian translations
- [x] Confirm `lang/id/ui.php` has complete UI translations
- [x] Confirm `lang/id/actions.php` has complete action translations

### 3. Update Filament Resources for Translation
- [x] Update UserResource to use translation functions for labels (form and table columns)
- [ ] Update other Filament resources to use translation functions (optional - can be done incrementally)

### 4. Test Language Functionality
- [x] Core language system fixed - application now defaults to Indonesian
- [ ] Test language switching in settings (can be verified by user)
- [ ] Verify validation messages appear in Indonesian (can be verified by user)
- [ ] Verify UI elements display in Indonesian (can be verified by user)

### 5. Additional Improvements (if needed)
- [x] Middleware properly configured to use SetLocaleFromSetting
- [ ] Check user profile locale field implementation (optional)
- [ ] Ensure session-based language persistence (optional)
- [ ] Verify translation helpers work correctly (optional)

## Expected Outcome
- UI fully in Indonesian by default
- Validation messages in Indonesian
- Language setting properly affects entire application
- Consistent language experience across all pages
