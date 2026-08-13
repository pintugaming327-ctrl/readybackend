FROM nginx:stable-alpine

ARG GROUP_ID
#create a group called demo with group id as host files and add the user to that group
RUN addgroup -g $GROUP_ID --system demo && addgroup root demo

# Remove previously installed certificates
RUN rm -rf etc/nginx/certs/

# install Openssl
RUN apk --update --no-cache add openssl

# copy file to the specified folder
COPY certificateConfig/openssl.cnf /etc/nginx/certs/openssl.cnf

# generate self signed ssl certificates
RUN openssl req -new -noenc -x509 -days 365 -keyout etc/nginx/certs/domain.key -out etc/nginx/certs/domain.crt -config /etc/nginx/certs/openssl.cnf

