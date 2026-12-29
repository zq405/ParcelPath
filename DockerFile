FROM php:8.2-apache

# 安装 PostgreSQL 依赖库并编译启用 pdo_pgsql 扩展
RUN apt-get update && apt-get install -y libpq-dev \
    && docker-php-ext-install pdo pdo_pgsql \
    && rm -rf /var/lib/apt/lists/*

# 复制项目代码到 Apache 默认网站目录
COPY . /var/www/html/

# 让 Apache 自动适配 Render 分配的环境变量 PORT（默认 10000），防止端口检测超时
CMD sh -c "sed -i 's/80/\${PORT:-80}/g' /etc/apache2/sites-available/000-default.conf /etc/apache2/ports.conf && apache2-foreground"
