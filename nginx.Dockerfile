FROM nginx:1.24.0-alpine

WORKDIR /var/www

# Install required packages
RUN apk update && apk upgrade \
    && apk add --no-cache openssl bash openssh logrotate \
    && adduser -D -H -u 1000 -s /bin/bash -G www-data www-data

# Build args for upstream services
ARG FRONTEND_UPSTREAM_CONTAINER=frontend
ARG FRONTEND_UPSTREAM_PORT=3000
ARG PHP_UPSTREAM_CONTAINER=app
ARG PHP_UPSTREAM_PORT=9000
ARG WEBSOCKET_UPSTREAM_CONTAINER=app
ARG WEBSOCKET_UPSTREAM_PORT=6001

# Create upstream config
RUN echo "upstream frontend-upstream { server ${FRONTEND_UPSTREAM_CONTAINER}:${FRONTEND_UPSTREAM_PORT}; }" > /etc/nginx/conf.d/upstream.conf && \
    echo "upstream php-upstream { server ${PHP_UPSTREAM_CONTAINER}:${PHP_UPSTREAM_PORT}; }" >> /etc/nginx/conf.d/upstream.conf

# Remove default NGINX site
RUN rm -f /etc/nginx/conf.d/default.conf

# Copy custom configs
COPY docker/nginx/nginx.conf /etc/nginx/nginx.conf
COPY docker/nginx/sites/default.conf /etc/nginx/sites-available/default.conf

# Enable site
RUN mkdir -p /etc/nginx/sites-enabled && \
    ln -sf /etc/nginx/sites-available/default.conf /etc/nginx/sites-enabled/default.conf

# Copy SSL certs and public assets
COPY docker/nginx/ssl/ /etc/nginx/ssl/
COPY --chown=www-data:www-data public /var/www/public

# Startup script
COPY ./docker/nginx/startup.sh /opt/startup.sh
RUN chmod +x /opt/startup.sh && sed -i 's/\r$//' /opt/startup.sh

CMD ["/opt/startup.sh"]

EXPOSE 80 443
