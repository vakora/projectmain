# Project Summary

## Overall Goal
The user is developing a multi-vendor e-commerce platform using Laravel 12.x with Filament v4 as the admin panel, following specific Iranian business requirements and conventions. The project involves generating and updating Filament resources to comply with v4 standards, particularly addressing import path changes from `Filament\Tables\Actions\*` to `Filament\Actions\*`.

## Key Knowledge
- **Technology Stack**: Laravel 12.x, PostgreSQL 18, Filament v4, Livewire v4
- **Database Schema**: 103 tables across 16 modules including user management, vendor management, product management, order management, etc.
- **Import Path Changes**: In Filament v4, all action imports must come from `Filament\Actions\*` instead of the old `Filament\Tables\Actions\*` paths
- **Error Pattern**: "Class not found" errors occur when using the old import paths in Filament v4
- **Localization**: All resources must have Persian labels, validation messages, and helper texts
- **File Structure**: Each resource with file uploads needs separate folders based on model name in `storage/app/public`

## Recent Actions
- [DONE] Updated multiple resource files to correct import paths from `Filament\Tables\Actions\*` to `Filament\Actions\*`
- [DONE] Fixed import paths in: QuestionsRelationManager.php, ReviewsRelationManager.php, SeoMetaRelationManager.php, ProductsRelationManager.php
- [DONE] Updated ProductsRelationManager.php to use correct action calls without full namespace
- [DONE] Updated QWEN.md documentation to include proper import patterns and error resolution guidelines
- [DONE] Added comprehensive section about Filament v4 import changes and error fixes to QWEN.md
- [DONE] Updated core rules in QWEN.md to reflect the new import requirements
- [DONE] Added validation checklist items for correct import path usage

## Current Plan
- [DONE] Ensure all resource files use correct Filament v4 import paths
- [DONE] Update documentation with proper import guidelines and error resolution
- [DONE] Verify all action usage follows the correct pattern in table configurations
- [DONE] Update validation checklists to include import path verification

---

## Summary Metadata
**Update time**: 2025-10-12T17:12:38.059Z 
