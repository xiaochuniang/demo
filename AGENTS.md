# AGENTS.md — Harness Engineering Guide

This document describes conventions for contributors, AI coding agents (e.g., GitHub Copilot), and CI/CD automation working on this monorepo.

---

## 仓库结构 (Repository Structure)

```
demo/
├── frontend/          # Vue 3 + TypeScript + Vite + Pinia 前端工程
│   ├── src/
│   │   ├── stores/    # Pinia stores
│   │   ├── App.vue
│   │   └── main.ts
│   ├── eslint.config.js
│   ├── .prettierrc.json
│   ├── vite.config.ts
│   └── package.json
├── backend/           # PHP + Yaf 后端骨架
│   ├── public/
│   │   └── index.php  # 入口文件
│   ├── application/
│   │   ├── controllers/
│   │   │   └── Index.php
│   │   └── Bootstrap.php
│   └── conf/
│       └── application.ini
├── .github/
│   └── workflows/
│       └── ci.yml     # CI 门禁
├── .vscode/           # VSCode 推荐配置
├── AGENTS.md          # 本文件
├── .gitignore
└── README.md
```

---

## 本地开发命令 (Local Development Commands)

### 前端

```bash
# 进入前端目录
cd frontend

# 安装依赖（需要 pnpm）
pnpm install

# 启动开发服务器
pnpm dev

# 构建生产包
pnpm build

# 代码检查
pnpm lint

# 格式化（写入）
pnpm format

# 格式检查（不写入，CI 使用）
pnpm format:check

# 运行单元测试
pnpm test
```

### 后端

```bash
# 后端不需要额外依赖安装；Yaf 为 PHP 扩展，需手动安装。
# 参考：https://pecl.php.net/package/yaf

# 使用 PHP 内置服务器快速验证骨架（仅开发用）：
php -S localhost:8080 -t backend/public backend/public/index.php
```

---

## CI / 门禁说明 (CI Gates)

CI 在每次 `push` 和 `pull_request` 到 `main` 分支时自动触发（`.github/workflows/ci.yml`）。

| Job      | 步骤                                    |
|----------|-----------------------------------------|
| frontend | install → lint → format:check → test → build |
| backend  | php -l（语法检查关键文件）              |

**PR 合并前必须通过所有 CI 检查。**

---

## 代码规范 (Code Style)

### 前端
- **ESLint**：`eslint.config.js`，支持 Vue 3 + TypeScript flat config。
- **Prettier**：`.prettierrc.json`，单引号、无分号、100 字符行宽。
- ESLint 与 Prettier 通过 `eslint-config-prettier` 消除冲突，Prettier 负责格式，ESLint 负责语义检查。
- 提交前请确保 `pnpm lint` 与 `pnpm format:check` 均通过。

### 后端
- PHP 代码需通过 `php -l` 语法检查。
- 推荐遵循 PSR-12 编码规范。

---

## 提交规范 (Commit Convention)

使用 [Conventional Commits](https://www.conventionalcommits.org/)：

```
<type>(<scope>): <subject>

feat(frontend): add user authentication store
fix(backend): handle null response in IndexController
chore(ci): upgrade Node.js to v20
docs: update AGENTS.md with new commands
```

常用类型：`feat` · `fix` · `chore` · `docs` · `refactor` · `test` · `style`

---

## GitHub Copilot 使用建议 (Copilot Guidelines)

### 建议使用场景
- 快速生成 Pinia store 模板（参考 `src/stores/counter.ts` 结构）
- 编写 Vitest 单测（需同时覆盖正常/边界/异常路径）
- 生成 PHP Controller 骨架（继承 `Yaf\Controller_Abstract`）
- 补全 TypeScript 类型定义

### 边界与注意事项
- **不要**让 Copilot 生成包含硬编码密钥/密码的代码
- **不要**直接采纳 Copilot 生成的依赖版本，需手动核对兼容性
- **必须**为所有新增的 store action 编写对应的 Vitest 测试
- 生成的 Vue 组件必须通过 `pnpm lint` 检查后才能提交
- 对于复杂业务逻辑，先写测试再让 Copilot 补全实现（TDD 方式）

---

## 注意事项 (Notes)

- **包管理器**：前端统一使用 `pnpm`，不要提交 `package-lock.json` 或 `yarn.lock`。
- **Node 版本**：推荐使用 LTS（当前 v20），可通过 `.nvmrc` 固定版本。
- **Yaf 扩展**：CI 中不安装 Yaf，仅做 PHP 语法检查；本地运行需自行安装 Yaf 扩展。
- **环境配置**：后端运行环境（Nginx/Apache/PHP-FPM/Docker）需开发者自行配置。
