# UNBOX VPS 新手入门指南

## 新版：通用 VPS 入门手册

面向个人用户、小团队和中小企业，以 Ubuntu 24.04 LTS 为例，兼顾 Mac 和 Windows。覆盖购买后的首次登录、SSH 密钥与防火墙配置、HTTPS 网站部署、异机备份、恢复演练和常见故障排查。

**新手建议从通用手册开始：**

- [在线阅读通用手册](guides/vps-beginner/README.md)
- [下载 PDF 手册（v1.0，9 页）](https://unboxvps.com/wp-content/uploads/2026/12/unbox-vps-handbook-v1.0.pdf)
- [获取 Markdown 源码](https://raw.githubusercontent.com/zhenz2699-stack/unbox-guide/main/guides/vps-beginner/README.md)（打开后另存为 `.md` 文件，或在 GitHub 文件页面选择 Download raw file）
- [阅读官网文章](https://unboxvps.com/vps-beginner-guide/)
- [查看官网文章 Markdown 版](guides/vps-beginner/website-article.md)

> **操作前必读：**先放行实际 SSH 端口，再启用防火墙；验证新窗口可以登录后再关闭旧会话；重装前先完成异机备份并验证恢复。步骤已做文档核查，尚未在真实 VPS 上完成端到端测试。

版本：1.0｜核查日期：2026-12-07

---

## 原有资料：搬瓦工 Mac / Windows 指南

以下保留原有内容与链接，供历史及特定场景参考。通用初始化和安全步骤请优先参考上方新版手册；分享报错前应遮盖密码、私钥、令牌等敏感信息。

电脑下载 WorkBuddy、QoderWork 或者其他本地 AI，直接把对应你电脑的链接发给 AI 就可以直接安装。如果不知道自己适合哪款，可以在[搬瓦工选型参考](https://unboxvps.com/)选择合适自己的。

## 内容概览

新手购买 VPS 后，下一步应该怎么做？

购买 VPS 后，很多新手不知道如何连接服务器、查看服务器信息、更新系统、配置基础安全环境。为了方便不同系统用户快速上手，我们整理了 Mac 和 Windows 两个版本的 VPS 入门操作指南。

这两份指南主要适合用于：

- 学习如何通过 SSH 连接 VPS
- 熟悉搬瓦工 KiwiVM 控制面板
- 了解服务器 IP、端口、root 密码等基础信息
- 完成 Ubuntu 系统更新
- 做好基础防火墙和安全配置
- 为后续部署网站、博客或个人项目做准备

你可以根据自己的电脑系统选择对应教程：

- [Mac 版指南](mac-guide.md)（macOS 用户）
- [Win 版指南](win-guide.md)（Windows 用户）

搭建过程中卡住了，直接把报错截图丢给任何 AI 助手，基本解决。

> **提醒**：VPS 应用于个人网站、博客部署、开发测试、远程运维学习、数据备份等合规场景。请遵守所在地法律法规、服务商使用条款以及相关平台规则。
