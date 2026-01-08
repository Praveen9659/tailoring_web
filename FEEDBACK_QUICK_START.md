# Feedback System - Quick Start Guide

## What's New?

Your website now has a complete feedback system with email capabilities!

## 🚀 Getting Started (3 Easy Steps)

### 1. Initialize Database
Visit: `http://localhost/app/tailoring_web/create_feedback_table.php`

This creates the necessary database table. You'll see a success message when complete.

### 2. Test the Feedback Form
- Go to your website home page
- Scroll down to "Share Your Feedback" section
- Fill out the form and submit
- You'll receive an email notification!

### 3. Manage Feedback
- Log in to admin panel
- Click "Feedback" in the sidebar
- View, search, and manage all submissions

## 📧 Email Features

### Customers Receive:
- ✅ Confirmation email after submitting feedback
- ✅ Unique reference ID for tracking
- ✅ Personalized thank you message

### Admin Receives:
- ✅ Complete feedback details
- ✅ Customer contact information
- ✅ Star ratings and categorization
- ✅ Real-time notifications

## 📁 Files Created

| File | Purpose |
|------|---------|
| `feedback.php` | Processes form submissions and sends emails |
| `create_feedback_table.php` | Sets up database table |
| `admin/feedback.php` | Admin management dashboard |
| `FEEDBACK_SETUP.md` | Complete setup documentation |

## 🎨 Website Changes

**Navigation Menu:**
- Added "Feedback" link to main menu

**New Section:**
- Complete feedback form with beautiful styling
- Star rating system
- Subject categorization
- Customer testimonial benefits section

## ⚙️ Configuration

Default email address: `kiruthikap121297@gmail.com`

To change, edit `feedback.php` line 60:
```php
$to = 'your-email@example.com';
```

## 🔒 Security Features

- Input validation and sanitization
- SQL injection prevention
- XSS protection
- Email address verification

## 📊 Admin Dashboard

The admin feedback page includes:
- Total feedback count
- New feedback alerts
- Search & filter options
- Status tracking (New, Read, Responded)
- Customer contact details
- Star ratings display

## 🆘 Troubleshooting

**Issue: Database table error**
→ Run `create_feedback_table.php` again

**Issue: Emails not sending**
→ Check if mail() is enabled on your server

**Issue: Form validation errors**
→ Fill all required fields (Name, Email, Subject, Message)

## 📞 Support

Check `FEEDBACK_SETUP.md` for detailed documentation and advanced configuration options.

---

## Summary

✅ **Feedback Form** - Customers can easily share feedback  
✅ **Email Notifications** - Automatic emails to admin and customer  
✅ **Admin Dashboard** - Manage all feedback in one place  
✅ **Professional** - Beautiful, responsive design  
✅ **Secure** - Input validation and protection  

**You're all set!** Start receiving customer feedback right away.
