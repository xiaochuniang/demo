# Demo Monorepo

A full-stack monorepo with:

- **Frontend**: Vue 3 + TypeScript + Vite + Pinia
- **Backend**: PHP + Yaf skeleton
- **CI**: GitHub Actions (lint / format / test / build for frontend; PHP syntax check for backend)

---

## 项目结构 (Project Structure)

```
demo/
├── frontend/   # Vue 3 + TS + Vite + Pinia 前端工程
├── backend/    # PHP + Yaf 后端骨架
├── .github/    # GitHub Actions CI 配置
├── .vscode/    # VSCode 推荐配置
├── AGENTS.md   # Harness Engineering 指引
└── README.md
```

---

## 前端开发 (Frontend Development)

**要求**: Node.js >= 18, pnpm >= 8

```bash
cd frontend

# 安装依赖
pnpm install

# 启动开发服务器 (http://localhost:5173)
pnpm dev

# 代码检查
pnpm lint

# 格式化
pnpm format

# 格式检查
pnpm format:check

# 运行单元测试
pnpm test

# 构建生产包
pnpm build
```

---

## 后端开发 (Backend Development)

后端为 **Yaf 骨架**，需要自行搭建运行环境。

**要求**:
- PHP >= 7.4
- Yaf PHP 扩展 ([安装说明](https://pecl.php.net/package/yaf))
- Web 服务器（Nginx / Apache）或 PHP 内置服务器

**使用 PHP 内置服务器快速启动（仅开发用）**:

```bash
php -S localhost:8080 -t backend/public backend/public/index.php
```

访问 `http://localhost:8080` 即可看到 JSON 响应：

```json
{"message": "Hello from Yaf!", "status": "ok"}
```

> **注意**: 生产环境需自行配置 Nginx/Apache + PHP-FPM，本仓库不提供运行环境配置。

---

## CI 门禁 (CI Gates)

每次 push 或 PR 到 `main` 分支时自动运行，详见 `.github/workflows/ci.yml`。

| Job      | 内容                                                  |
|----------|-------------------------------------------------------|
| frontend | pnpm install → lint → format:check → test → build    |
| backend  | PHP 语法检查（php -l）                                |

---

## 开发规范

详见 [AGENTS.md](./AGENTS.md)。
