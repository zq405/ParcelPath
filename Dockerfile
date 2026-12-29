FROM php:8.2-apache

# 安装 PostgreSQL 依赖库并启用 pdo_pgsql 扩展
RUN apt-get update && apt-get install -y libpq-dev \
    && docker-php-ext-install pdo pdo_pgsql \
    && rm -rf /var/lib/apt/lists/*

# 复制项目代码到 Apache 默认网站目录
COPY . /var/www/html/

# 直接重写 ports.conf 和默认站点配置，让 Apache 使用 Render 分配的 PORT（默认 10000）
RUN echo 'Listen ${PORT}' > /etc/apache2/ports.conf \
    && sed -i 's/<VirtualHost \*:80>/<VirtualHost *:${PORT}>/g' /etc/apache2/sites-available/000-default.conf

# 启动前给 PORT 设置默认值 10000（防止环境变量未定义），再启动 Apache
CMD sh -c 'export PORT=${PORT:-10000} && apache2-foreground'
