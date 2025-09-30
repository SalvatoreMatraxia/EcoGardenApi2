# 📮 EcoGarden API - Postman Test Guide

## 🚀 Configuration Postman

### Base URL
```
http://127.0.0.1:8000
```

### Environment Variables
```
base_url: http://127.0.0.1:8000
user_token: (auto-populated)
admin_token: (auto-populated)
```

---

## 🔑 1. AUTHENTICATION ROUTES (Public)

### Register User
```http
POST {{base_url}}/user
Content-Type: application/json

{
  "email": "testuser@example.com",
  "password": "password123",
  "city": "Milano"
}
```
**Expected**: `201 Created`

### Login User
```http
POST {{base_url}}/auth
Content-Type: application/json

{
  "email": "testuser@example.com",
  "password": "password123"
}
```
**Expected**: `200 OK` with JWT token

**Post-Response Script:**
```javascript
if (pm.response.code === 200) {
    const response = pm.response.json();
    pm.environment.set("user_token", response.token);
}
```

### Login Admin
```http
POST {{base_url}}/auth
Content-Type: application/json

{
  "email": "admin@example.com",
  "password": "password"
}
```
**Expected**: `200 OK` with JWT token + ROLE_ADMIN

**Post-Response Script:**
```javascript
if (pm.response.code === 200) {
    const response = pm.response.json();
    pm.environment.set("admin_token", response.token);
}
```

---

## 👤 2. USER ROUTES (Authenticated)

### Get Current Month Conseils
```http
GET {{base_url}}/conseil
Authorization: Bearer {{user_token}}
```
**Expected**: `200 OK` with current month conseils

### Get Specific Month Conseils
```http
GET {{base_url}}/conseil/3
Authorization: Bearer {{user_token}}
```
**Expected**: `200 OK` with March conseils

### Get Weather for Specific City
```http
GET {{base_url}}/meteo/Milano
Authorization: Bearer {{user_token}}
```
**Expected**: `200 OK` with Milano weather data

### Get Weather for User City
```http
GET {{base_url}}/meteo
Authorization: Bearer {{user_token}}
```
**Expected**: `200 OK` with user's city weather data

---

## 🔒 3. ADMIN ROUTES (Admin Only)

### Create New Conseil
```http
POST {{base_url}}/conseil
Authorization: Bearer {{admin_token}}
Content-Type: application/json

{
  "content": "Piantate i pomodori in aprile per un raccolto estivo",
  "months": [4, 5]
}
```
**Expected**: `201 Created`

### Update Conseil
```http
PUT {{base_url}}/conseil/10
Authorization: Bearer {{admin_token}}
Content-Type: application/json

{
  "content": "Piantate i pomodori in aprile e maggio per un raccolto ottimale",
  "months": [4, 5, 6]
}
```
**Expected**: `200 OK`

### Delete Conseil
```http
DELETE {{base_url}}/conseil/10
Authorization: Bearer {{admin_token}}
```
**Expected**: `200 OK`

### Update User
```http
PUT {{base_url}}/user/10
Authorization: Bearer {{admin_token}}
Content-Type: application/json

{
  "city": "Roma",
  "roles": ["ROLE_USER"]
}
```
**Expected**: `200 OK`

### Delete User
```http
DELETE {{base_url}}/user/10
Authorization: Bearer {{admin_token}}
```
**Expected**: `200 OK`

---

## ❌ 4. ERROR TESTING

### Unauthorized Access
```http
GET {{base_url}}/conseil
```
**Expected**: `401 Unauthorized`

### Forbidden Access (User trying Admin route)
```http
POST {{base_url}}/conseil
Authorization: Bearer {{user_token}}
Content-Type: application/json

{
  "content": "Test non autorizzato",
  "months": [1]
}
```
**Expected**: `403 Forbidden`

### Invalid Month
```http
GET {{base_url}}/conseil/13
Authorization: Bearer {{user_token}}
```
**Expected**: `400 Bad Request`

### City Not Found
```http
GET {{base_url}}/meteo/CittaInesistente123
Authorization: Bearer {{user_token}}
```
**Expected**: `404 Not Found`

### Wrong Credentials
```http
POST {{base_url}}/auth
Content-Type: application/json

{
  "email": "admin@example.com",
  "password": "wrong_password"
}
```
**Expected**: `401 Unauthorized`

### Invalid Email Format
```http
POST {{base_url}}/user
Content-Type: application/json

{
  "email": "invalid-email",
  "password": "password123",
  "city": "Milano"
}
```
**Expected**: `400 Bad Request`

---

## 📋 Testing Checklist

- [ ] ✅ User registration works
- [ ] ✅ User login returns valid JWT
- [ ] ✅ Admin login returns JWT with ROLE_ADMIN
- [ ] ✅ Authenticated users can access conseil routes
- [ ] ✅ Authenticated users can access meteo routes
- [ ] ✅ Admin can create/update/delete conseils
- [ ] ✅ Admin can update/delete users
- [ ] ✅ Unauthorized requests return 401
- [ ] ✅ Users cannot access admin routes (403)
- [ ] ✅ Invalid data returns appropriate error codes
- [ ] ✅ Cache works for weather API

---

## 🎯 Quick Test Sequence

1. **Register** a new user → `POST /user`
2. **Login** as user → `POST /auth` (save token)
3. **Login** as admin → `POST /auth` (save token)
4. **Get conseils** → `GET /conseil/3`
5. **Get weather** → `GET /meteo/Milano`
6. **Create conseil** as admin → `POST /conseil`
7. **Try admin route** as user → Should get 403
8. **Test without token** → Should get 401

---

## 📚 Status Codes Reference

| Code | Meaning | When |
|------|---------|------|
| 200 | OK | Successful GET/PUT/DELETE |
| 201 | Created | Successful POST |
| 400 | Bad Request | Invalid data/validation error |
| 401 | Unauthorized | Missing/invalid JWT token |
| 403 | Forbidden | Valid token but insufficient permissions |
| 404 | Not Found | Resource doesn't exist |
| 409 | Conflict | Email already exists |
| 500 | Server Error | Internal server error |