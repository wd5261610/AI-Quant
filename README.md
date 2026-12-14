# AI-Quant

基于 Laravel 8 构建的数字资产投资管理平台**演示项目**，用于展示账户体系、投资方案、支付网关接入、内容管理与后台运营等功能的工程实现方式。

> ⚠️ **重要声明：本项目仅用于技术学习与功能演示，系统内资金、收益、佣金均为虚拟数据，不得用于非法集资、传销、诈骗等任何违法活动。完整条款请阅读 [合规声明与风险揭示](COMPLIANCE.md)。**

## 合规与风险

- [合规声明与风险揭示（COMPLIANCE.md）](COMPLIANCE.md)
- 系统不提供任何真实金融服务，不对接真实交易或资产管理
- 严禁将本项目用于庞氏结构运营、多级返佣拉人头或无牌金融业务
- 部署前请完成 [合规上线自查清单](COMPLIANCE.md#七合规上线自查清单)

## 功能模块

**前台**
- 首页区块化内容（横幅、公告、方案、常见问题、博客、联系方式等）
- 用户注册 / 登录 / 邮箱验证 / 两步验证
- 投资方案购买、收益明细、交易与转账记录
- 充值（多支付网关）、提现申请、KYC 认证
- 博客文章列表与详情（按分类筛选）、评论
- 多语言（默认中文）

**后台**
- 仪表盘与数据统计
- 用户、方案、投资与利息、充值 / 提现审核
- 支付网关配置（Stripe、PayPal、Razorpay、Mollie、CoinPayments 等）
- 博客分类 / 文章、FAQ 分类 / 问答管理
- 前台页面与区块内容编辑、语言包管理
- 角色权限、系统设置、邮件模板、SEO 与统计配置

## 技术栈

| 组件 | 版本 / 说明 |
| --- | --- |
| PHP | 8.1 |
| 框架 | Laravel 8 |
| 数据库 | MySQL 5.7+ / 8.0 |
| 前端 | Blade 模板、Bootstrap、jQuery |
| 许可证 | Apache License 2.0 |

## 目录结构

```
.
├── index.php            # 站点入口
├── asset/               # 主题静态资源与上传文件
├── core/                # Laravel 应用（app、routes、resources、database 等）
├── COMPLIANCE.md        # 合规声明与风险揭示
└── LICENSE              # Apache License 2.0
```

## 本地部署

1. 安装 PHP 8.1、Composer、MySQL，并将站点根目录指向本项目根目录（`index.php` 所在位置）。
2. 进入 `core/` 目录安装依赖：
   ```bash
   composer install
   ```
3. 复制环境配置并生成密钥：
   ```bash
   cp .env.example .env
   php artisan key:generate
   ```
4. 在 `.env` 中配置数据库、邮件与支付网关参数（**不要将 `.env` 提交到仓库**）。
5. 初始化数据库：
   ```bash
   php artisan migrate
   php artisan db:seed   # 可选：演示数据
   ```
6. 配置 Web 服务器伪静态到 `index.php`，并确保 `core/storage`、`core/bootstrap/cache` 可写。
7. 配置定时任务（利息、佣金结算等演示逻辑）：
   ```
   * * * * * cd /path/to/core && php artisan schedule:run >> /dev/null 2>&1
   ```

## 安全与合规提示

- 生产环境请删除默认管理员账号、测试密钥与演示数据
- 用户证件、充值凭证等敏感文件应加密存储并限制访问
- 如密钥曾进入版本库，请立即轮换
- 本项目不构成投资建议或法律意见，展业前请咨询专业机构

## 许可证

[Apache License 2.0](LICENSE)
