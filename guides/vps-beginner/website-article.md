章编辑信息（待发布）

SEO 标题：VPS 新手入门教程：SSH 登录、安全配置、网站部署与备份 | UNBOX
URL 路径建议：/guides/vps-beginner/
描述：面向个人和中小企业的 VPS 入门教程，以 Ubuntu 24.04 为例，讲解 Mac、Windows 首次 SSH 登录、密钥与防火墙、Nginx HTTPS 网站部署、异机备份和常见故障排查。
文章 H1：VPS 新手入门：从首次登录到网站上线与数据备份
分类建议：新手指南
版本：1.0
核查日期：2026-12-07
状态：待审核，未发布

发布说明：下方正文可直接用作文章，配套 HTML 包含完整正文。canonical、正式下载链接、作者、实际发布日期与结构化数据应在确认正式地址后由 CMS 填写，不编造 URL 和评价数据。站内文章使用一个 H1；用普通 HTML 展示正文，保留代码块和官方参考链接。PDF 与 Markdown 下载卡片可放在导语后，其他社区板块可复用卡片并链接到本文章，避免重复发布整篇正文。核查日期不等同于发布日期。

---

# VPS 新手入门：从首次登录到网站上线与数据备份

版本：1.0｜核查日期：2026-12-07｜适用读者：个人用户、小团队和中小企业的网站维护者。

从第一次登录，到一个能访问、能维护、能恢复的网站。

## 阅读前先确认

本手册以全新 Ubuntu 24.04 LTS VPS 为操作基线，电脑端兼顾 macOS 和 Windows；其他发行版、已有业务服务器、Docker 或托管面板环境不可直接照搬。示例部署静态企业介绍页、个人作品集或项目说明页。WordPress、商城和数据库应用还需要单独的应用安全与一致性备份方案。

所有 IP、端口和域名都必须替换。203.0.113.10 是文档示例地址，不能连接；example.com 是示例域名，不能用于申请你的证书。下文以 SSH 端口 12345 为例，实际可能是 22 或其他值，以服务商面板及 SSH 实际监听结果为准。

操作顺序：确认恢复入口 → 首次登录 → 更新 → 普通管理员与密钥 → 防火墙 → 网站与 HTTPS → 异机备份 → 恢复演练。

**三个停手点：没有异机备份不要重装；没有验证第二个登录窗口不要关闭旧会话；配置检查报错不要继续重载服务。**

本稿经过官方文档对照与命令审阅，未在真实 VPS 上端到端执行。上线前应在同版本测试机演练，并按服务商的镜像与网络规则复核。

## 1. 购买后：先认识控制面板

VPS 是一台由你维护的远程计算机。服务商面板管理电源、重装和救援；SSH 用于日常维护；域名 DNS 把名字指向服务器。三者登录信息并不相同。

购买时按真实需求核对 CPU、内存、磁盘、流量、带宽、机房、续费价及备份费用。退款和可用性条件以服务商当时条款为准；按要求填写真实账户信息。不要沿用旧文章的固定价格或无条件退款承诺。

在密码管理器中保存：服务商入口、账户和恢复码、公网 IPv4/IPv6、系统版本、SSH 用户/端口、凭据来源、到期日。服务商账号和邮箱开启多因素验证。密码、私钥、恢复码不能放到公开帖子或发给 AI。

使用 KiwiVM 的用户可从服务管理进入面板，核对 Main controls 的 IP、SSH 端口和状态；不同界面的栏目可能变化。先找到浏览器控制台或救援入口并确认可用。其他服务商还可能有安全组、网络 ACL、云防火墙，必须同时检查。

**不要把重装当作首次登录的必要步骤。** 先确认现有系统和文件。如果确实需要重装，重装通常会清空系统盘：先把网站、数据库导出、配置和密钥等备份到另一台设备，验证能恢复，再核对要删除的磁盘和快照范围。重装后重新获取 IP、端口、密码与主机指纹。

## 2. 首次登录：分清电脑和服务器

### 2.1 在自己的电脑上执行

macOS 打开“终端”；Windows 打开 PowerShell，先运行 ssh -V。若找不到 ssh，在 Windows 的“可选功能”中安装 OpenSSH 客户端，无需安装服务器组件。输入：

```bash
ssh -p 12345 root@203.0.113.10
```

若服务商提供的是 ubuntu 等普通用户，用那个用户名，不必改为 root。密码输入时不显示字符是正常现象。

第一次出现主机指纹时，不要立即输入 yes。通过可信的服务商控制台，在服务器运行以下命令，与电脑显示的对应 ED25519 指纹比对：

```bash
ssh-keygen -lf /etc/ssh/ssh_host_ed25519_key.pub
```

无法独立核实时先找服务商确认。看到主机密钥改变警告也不要盲目删除记录；确认是否重装、换 IP，排除连接到错误机器后才更新。

### 2.2 登录成功后，在服务器执行

```bash
whoami
cat /etc/os-release
hostname
```

确认是目标 VPS、Ubuntu 24.04。下文服务器命令统一写 sudo；若当前为 root，可去掉 sudo。缺少 sudo 时由 root 安装 sudo 后再创建管理员。输出不符就停止套用本手册。

## 3. 更新系统，建立普通管理员

在服务器执行：

```bash
sudo apt update
sudo apt upgrade
sudo apt install sudo ufw nginx unattended-upgrades
```

阅读升级提示再确认，不必强制无交互升级。保留自己修改过的配置前先看差异；不要在升级中途断电。若 /var/run/reboot-required 存在，安排重启窗口，确认救援入口和备份后运行 sudo reboot，稍后重新连接。生产业务应先验证兼容性。

若服务商已经给了可 sudo 的普通账号，可继续使用；否则由 root 执行：

```bash
adduser unbox
usermod -aG sudo unbox
```

为 unbox 设置独立强密码，用于 sudo。电脑另开一个窗口验证：

```bash
ssh -p 12345 unbox@203.0.113.10
```

新窗口在服务器运行 sudo -v，应能完成权限验证。旧 root 会话保留到后续检查结束。

### 3.1 配置密钥登录

在电脑生成密钥，设置口令；若提示同名文件已存在，取消并选新文件名，不要覆盖已有密钥：

```bash
ssh-keygen -t ed25519 -f ~/.ssh/unbox_vps
```

显示公钥：macOS 用 cat ~/.ssh/unbox_vps.pub；Windows PowerShell 用 Get-Content $HOME/.ssh/unbox_vps.pub。只复制以 ssh-ed25519 开头的整行公钥。没有 .pub 的文件是私钥，应留在电脑并加密备份。

在已登录的 unbox 服务器会话执行：

```bash
mkdir -p ~/.ssh
chmod 700 ~/.ssh
nano ~/.ssh/authorized_keys
chmod 600 ~/.ssh/authorized_keys
```

在编辑器中追加公钥，保留已有内容，每个公钥一行；nano 用 Ctrl+O、回车保存，Ctrl+X 退出。若没有 nano，先 sudo apt install nano。不要在 root 的目录中误配置 unbox 的公钥。

在电脑新开窗口，强制只测试公钥认证：

```bash
ssh -i ~/.ssh/unbox_vps -o PreferredAuthentications=publickey -o PasswordAuthentication=no -p 12345 unbox@203.0.113.10
```

输入密钥口令后登录成功，并且 sudo -v 成功，才继续。如果密钥失败，检查所属用户与权限，不要关闭密码入口。

### 3.2 收紧 SSH（验证后操作）

在服务器先备份 SSH 配置：

```bash
sudo cp -a /etc/ssh /root/ssh-config-before-unbox
sudo nano /etc/ssh/sshd_config.d/00-unbox.conf
```

写入：

```text
PubkeyAuthentication yes
PermitRootLogin no
PasswordAuthentication no
KbdInteractiveAuthentication no
```

此配置适用于未启用 SSH 多因素认证的普通密钥方案。已配置 MFA 或集中认证的机器不要照搬。Ubuntu 会加载配置片段，重复选项与 Match 块可能影响最终结果，应检查实际生效值：

```bash
sudo /usr/sbin/sshd -t
sudo /usr/sbin/sshd -T | grep -E '^(port|pubkeyauthentication|permitrootlogin|passwordauthentication|kbdinteractiveauthentication) '
sudo systemctl reload ssh
```

第一条必须无错误，第二条应符合刚写入的值，否则先排查配置顺序，不要继续。若有 Match 块，需按实际用户和地址用 sshd -T -C 检查。Ubuntu 的 socket 激活也可能影响端口，监听端口以 sudo ss -lntp 为准。本手册不要求更改 SSH 端口。

再次用新窗口验证密钥登录和 sudo，成功后才退出旧窗口。如果失败，在旧窗口或服务商控制台移走新片段、检查原有配置，sshd -t 通过后重载。不要直接把整个旧目录覆盖回去。

## 4. 防火墙：先放行 SSH，再启用

在服务器查看 sudo ss -lntp，确认 SSH 实际端口。以下 12345 必须替换为该端口；有多个有效 SSH 监听端口时逐一放行。安全组也要允许相同端口，规则来源可以先用自己的固定公网地址；动态 IP 用户收窄前应规划恢复入口。

```bash
sudo ufw status verbose
sudo ufw default deny incoming
sudo ufw default allow outgoing
sudo ufw allow 12345/tcp
sudo ufw allow 80/tcp
sudo ufw allow 443/tcp
sudo ufw show added
sudo ufw enable
sudo ufw status verbose
```

只在确认 SSH 放行规则正确后回答启用提示。保留当前会话，从新窗口再次登录，验证成功再继续。默认拒绝策略不适用于已有其他业务的服务器，操作前应逐项保留所需规则。不要运行 ufw reset，也不使用 --force 跳过确认。

网站对外开放 80/443；数据库、内部面板和应用端口不要随意向全网开放。IPv6 已启用时也要核对 UFW 的 IPv6 支持和安全组规则。Docker 发布端口可能绕开常规 UFW 规则，本手册不覆盖该环境。

若把自己锁在门外，使用面板控制台修正放行规则；必要时在控制台临时 sudo ufw disable，修正规则后立即重新启用。关闭防火墙不能作为长期修复。

## 5. 部署一个 HTTPS 静态网站

本章只适用于刚安装 Nginx、没有已有站点的机器。不要覆盖现有网站配置。网站目录不能存放数据库导出、.env、备份和私钥。

### 5.1 在服务器准备页面

```bash
sudo install -d -m 755 /var/www/unbox
printf '%s\n' '<!doctype html><html lang="zh-CN"><meta charset="utf-8"><title>我的网站</title><h1>网站已上线</h1></html>' | sudo tee /var/www/unbox/index.html >/dev/null
sudo chmod 644 /var/www/unbox/index.html
sudo nano /etc/nginx/sites-available/unbox
```

写入以下内容，把两处 example.com 替换为自己的域名：

```nginx
server {
    listen 80;
    listen [::]:80;
    server_name example.com;
    root /var/www/unbox;
    index index.html;
    location / {
        try_files $uri $uri/ =404;
    }
}
```

若机器禁用 IPv6，移除 [::] 监听行。启用新站点：

```bash
sudo ln -s /etc/nginx/sites-available/unbox /etc/nginx/sites-enabled/unbox
sudo nginx -t
sudo systemctl enable --now nginx
sudo systemctl reload nginx
curl -I -H 'Host: example.com' http://127.0.0.1
```

nginx -t 报错时停止，先修复，不重载。软链接已存在时先检查目标，不要强制覆盖。预期看到 HTTP 200；浏览器访问 IP 可能仍显示默认欢迎页，域名匹配才是本章站点的验收方式。

### 5.2 绑定域名并启用 HTTPS

在域名 DNS 管理处添加根域名的 A 记录，值为服务器公网 IPv4。只有 IPv6 确实可用时才加 AAAA；错误 AAAA 可能导致部分用户和证书验证失败。初次验证可先关闭第三方 DNS 代理。若增加 www，需同时增加 DNS 记录并加入 server_name 和证书域名。

电脑执行 nslookup example.com，核对解析；浏览器访问 http://你的域名，应出现自定义页面。解析缓存、TTL 和代理可能导致延迟，不能只以“等几分钟”判断成功。

在这台没有其他 Certbot 安装方式的新 Ubuntu 服务器上，采用 Ubuntu 软件源包方案：

```bash
sudo apt install certbot python3-certbot-nginx
sudo certbot --nginx -d example.com
```

若提示找不到包，先核对 Ubuntu 版本及 universe 软件源是否启用，再更新软件包索引；不要改用不明安装脚本。按提示填写邮箱、确认条款，完成域名验证。需要域名解析正确，外部可达 TCP 80/443，且无其他验证策略阻断；不要混用 apt 与 snap 安装的 Certbot。官方 Certbot 当前推荐的 snap 安装路径见参考资料，采用该路径时应完整遵循官方流程，不重复安装。

```bash
sudo nginx -t
curl -I https://example.com
sudo certbot renew --dry-run
systemctl list-timers --all | grep -i certbot
```

浏览器访问 HTTPS，确认没有证书警告，HTTP 能跳转到 HTTPS；检查证书包含自己的域名。确认自动续期定时器存在并启用，dry-run 通过后仍应监测实际到期日。若失败看日志，不要频繁重复正式申请。HTTP 阶段只做演示，不提交密码和个人数据。

正式页面还应有明确的网站标题、联系方式与适用的隐私说明。WordPress、Node.js 或电商项目另按官方部署指南配置；数据库通常监听本机或私网，应用升级和备份策略单独制定。

## 6. 备份：能下载，还要能恢复

快照方便回滚，但不等于独立备份。账户被盗、磁盘故障或误删可能同时影响原机和快照。至少保留生产数据、独立备份与一份异地/离线副本，并定期试恢复。敏感备份应加密存储，密钥另存，不进入网站目录。

### 6.1 为本章静态站点做手动备份

在服务器执行，记录输出的文件名。目录有密码和证书私钥，故只允许管理员读取：

```bash
sudo install -d -m 700 /var/backups/unbox
sudo bash -c 'umask 077; tar -czf /var/backups/unbox/site-$(date +%F-%H%M%S).tar.gz -C / var/www/unbox etc/nginx etc/letsencrypt'
sudo ls -lh /var/backups/unbox
```

任何 tar 报错都要处理；命令仅覆盖本章静态站点，不含数据库、邮件或其他应用。动态站点必须先用数据库官方工具做一致性导出，并备份上传文件和配置；不能直接打包正在写入的数据库目录。

选取刚生成的实际文件名，替换下方 site-时间.tar.gz。在服务器的 unbox 会话执行：

```bash
sudo install -m 600 -o unbox -g unbox /var/backups/unbox/site-时间.tar.gz /home/unbox/site-时间.tar.gz
sha256sum /home/unbox/site-时间.tar.gz
```

在电脑的备份目录执行（scp 的端口参数是大写 -P）：

```bash
scp -i ~/.ssh/unbox_vps -P 12345 unbox@203.0.113.10:site-时间.tar.gz .
```

电脑核对 SHA-256：macOS 用 shasum -a 256 site-时间.tar.gz；Windows 用 Get-FileHash .\site-时间.tar.gz -Algorithm SHA256。两端结果应相同。把下载文件放入加密存储；确认异机副本无误后，可删除服务器家目录中的中转副本，保留备份目录中的正式副本。校验和只能检验传输完整性，不能替代恢复测试。

### 6.2 恢复演练

在隔离测试 VPS 上用相同系统安装 Nginx 和 Certbot，把备份传到测试机。先列出内容，再解包到暂存目录，不直接覆盖系统：

```bash
tar -tzf site-时间.tar.gz
mkdir -m 700 restore-check
tar -xzf site-时间.tar.gz -C restore-check
```

只恢复来源可信、已核对路径的归档。先检查 restore-check/var/www/unbox 的页面；需要完整恢复时，备份目标机当前配置，再由管理员把网站文件和配置放回原路径，恢复正确的所有者与权限。证书私钥只给必要账户读取。Nginx 配置用 nginx -t 验证后再重载，必要时重新签发证书。迁移前用测试域名或本地 hosts 验证页面、HTTPS 和续期，不急于修改正式 DNS。动态应用还必须验证数据库恢复和业务数据一致。

### 6.3 把备份变成维护流程

建议按业务可接受的数据损失设置频率：小型静态站点每日及每次改版前备份；订单等高频数据需要更高频率和应用专用方案。初始保留策略可为每日 7 份、每周 4 份、每月 3 份，先评估容量。用服务商备份服务或经过测试的备份工具设置每日任务、独立存储和失败通知；至少每月完成一次恢复演练，记录时间、文件、结果和责任人。在自动任务尚未建立前，应明确由谁手动执行，不把“有脚本”当成“已备份”。

## 7. 常见故障：按层排查

### SSH 连接超时

先看面板是否运行、IP 和端口是否变化，再查安全组、UFW、路由与运营商网络。Windows 可用 Test-NetConnection 203.0.113.10 -Port 12345 检查 TCP；Mac 可用 nc -vz 203.0.113.10 12345。ping 不通不能独立证明服务器宕机。登录不了时从面板控制台查看 sudo ss -lntp 与 sudo systemctl status ssh ssh.socket --no-pager。

### Connection refused

通常表示目标路径可达但端口没有接受连接，或网络设备主动拒绝。核对端口和服务状态，检查启动日志，不必立即重装。Ubuntu 的 SSH 可能使用 socket 激活，结合 ssh.socket 与实际监听判断。

### Permission denied (publickey)

核对用户名、-i 指定的密钥、公钥是否在对应用户的 authorized_keys、目录 700 与文件 600、所有者是否正确。电脑运行 ssh -v 查看诊断，服务器用 sudo journalctl -u ssh --since '15 minutes ago' 查看日志。分享前遮盖账号、IP 和敏感信息，不发送私钥。

### 主机密钥改变

先通过服务商控制台核实指纹。只有确认是自己的重装或换机后，才在电脑用 ssh-keygen -R '[203.0.113.10]:12345' 移除对应旧条目；默认端口可能以单独 IP 记录。然后再次核对新指纹。不要关闭主机密钥校验。

### 网站打不开、404、403 或 502

先查 DNS A/AAAA，再查安全组和 80/443，然后在服务器执行：

```bash
sudo systemctl status nginx --no-pager
sudo nginx -t
sudo ss -lntp
sudo tail -n 50 /var/log/nginx/error.log
```

404：核对域名、root 目录和文件名；403：检查 index 和目录读取/遍历权限，不用 chmod -R 777；502 通常与反向代理的上游服务有关，本章静态站点不需要上游，检查是否加载了其他配置。只返回欢迎页时检查域名是否命中 server_name。

### HTTPS 失败或到期

检查域名拼写、系统时间 timedatectl、A/AAAA、公网 80/443、CAA 和 DNS 代理；查看 /var/log/letsencrypt/letsencrypt.log，检查续期定时器。修复原因后再做 dry-run，不跳过浏览器证书警告。

### 磁盘满、变慢或更新失败

```bash
df -h
df -i
free -h
uptime
sudo journalctl -p err --since today
```

先确认磁盘容量、inode、内存及错误日志。不要不分目录地删除文件，不删数据库目录，也不要用关防火墙或扩大权限解决性能问题。APT 被占用时等待合法更新进程完成，不直接删锁文件。疑似入侵时从服务商控制台隔离访问、保留日志并更换凭据，在干净机器恢复可信备份。

## 8. 交付与日常维护清单

上线前逐项勾选：

- [ ] 服务器系统、IP、SSH 实际端口与救援入口已记录。
- [ ] 服务商及邮箱开启 MFA，账号资料符合要求。
- [ ] 已验证普通管理员密钥登录与 sudo，SSH 密码和 root 远程登录已按方案关闭。
- [ ] UFW 与服务商网络规则一致，启用后已从新窗口登录验证。
- [ ] HTTPS 页面可从外部访问，DNS 和证书续期检查通过。
- [ ] 网站目录无私钥、备份或数据库导出。
- [ ] 异机备份已校验，已在隔离环境恢复一次，自动任务与失败通知有人负责。
- [ ] 记录维护人、到期日、备份位置、恢复目标时间及业务可接受的数据损失。

每周检查更新、磁盘、备份任务与异常日志；每月试恢复、核对证书和账户权限；改版前先备份。可运行 sudo dpkg-reconfigure -plow unattended-upgrades 配置自动安全更新，并检查 /etc/apt/apt.conf.d 中的实际设置和更新日志。自动安全更新不替代业务测试和有计划的重启，不建议新手直接打开无人值守重启。

## 9. 版本关系与参考资料

本版是新增的通用手册，原有 README、Mac 版和 Windows 版保持原样，作为历史与特定场景参考。本版复用“面板信息 → SSH → 系统更新”的流程并重新编写内容，不复用旧版截图、推广价格或脚本。旧文的单一应用部署不属于通用 VPS 初始化步骤。本通用版本现已独立发布；原有指南继续保留。

旧资料存在的风险：直接确认未知 SSH 指纹；没有先放行 SSH 就启用 UFW；重装缺少备份前置条件；远程脚本未经审阅直接以 root 执行；配置文件权限过宽；把完整配置或报错直接交给 AI。新版分别用指纹核验、分步放行、异机恢复、最小权限与脱敏流程替代。服务商特定的网络防护能力不作一概而论。

资料核查日期均为 2026-12-07。以下为依据，不代表已在用户机器执行；发行版、云镜像或软件版本变化时应重新验证。

- 原总指南：https://github.com/zhenz2699-stack/unbox-guide/blob/main/README.md
- 原 Mac 指南：https://github.com/zhenz2699-stack/unbox-guide/blob/main/mac-guide.md
- 原 Windows 指南：https://github.com/zhenz2699-stack/unbox-guide/blob/main/win-guide.md
- Ubuntu OpenSSH（配置、验证与密钥）：https://ubuntu.com/server/docs/how-to/security/openssh-server/
- Ubuntu UFW（默认策略与放行规则）：https://ubuntu.com/server/docs/how-to/security/firewalls/
- Ubuntu Nginx（安装和服务管理）：https://ubuntu.com/server/docs/how-to/web-services/install-nginx/
- Ubuntu 自动更新：https://ubuntu.com/server/docs/how-to/software/automatic-updates/
- Ubuntu 备份与恢复：https://ubuntu.com/server/docs/how-to/backups/back-up-using-shell-scripts/
- OpenSSH 密钥工具：https://man.openbsd.org/ssh-keygen
- Windows OpenSSH：https://learn.microsoft.com/en-us/windows-server/administration/openssh/openssh_install_firstuse
- Ubuntu 24.04 Certbot Nginx 插件包（本手册 apt 路径）：https://packages.ubuntu.com/noble/python3-certbot-nginx
- Certbot 官方 Nginx 指南（snap 路径）：https://certbot.eff.org/instructions?ws=nginx&os=snap