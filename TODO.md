# Standardize Fine System to 2,000 per day after 7 days (Students Only)

## Tasks
- [x] Update Loan model's calculateFine() to only calculate fines for students (role 'siswa')
- [x] Fix Admin/LoanController.php return() method to use 2000 instead of 5000
- [x] Update resources/views/siswa/loans/index.blade.php to use calculateFine() instead of hardcoded 5000
- [x] Fix Siswa/LoanController.php returnBook() method to use 2000 instead of 5000
- [x] Verify other views use consistent fine calculation (all use calculateFine() method)
- [x] Test the fine system across different scenarios (tested: students get fines, teachers don't; negative fine for future dates)
- [x] Fix calculateFine() to return positive values only (no negative fines)

## Notes
- Fines only apply to students (siswa), not teachers (guru)
- Fine rate: 2,000 per day after 7 days from loan date
- Use Loan::calculateFine() method for consistency
