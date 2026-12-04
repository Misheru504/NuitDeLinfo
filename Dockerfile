FROM alpine:latest
RUN apk add --no-cache php

WORKDIR /www
COPY . /www

EXPOSE 8080
CMD ["php", "-S", "0.0.0.0:8080", "-t", "/www"]