#!/bin/bash

# Configuration
REGISTRY="naif775devops"
PROJECT="salon-management-system"
VERSION=${1:-latest}

echo "Starting build and push for $PROJECT:$VERSION..."

# Build App Image
echo "Building $REGISTRY/$PROJECT:app..."
docker build --target app -t $REGISTRY/$PROJECT:app -t $REGISTRY/$PROJECT:app-$VERSION .

# Build Web Image
echo "Building $REGISTRY/$PROJECT:web..."
docker build --target web -t $REGISTRY/$PROJECT:web -t $REGISTRY/$PROJECT:web-$VERSION .

# Tag MySQL and Redis (optional, but requested by user to push all images)
# Note: Usually we use official images for DB and Redis, but user asked to push them too.
# We'll just pull, tag and push them.
echo "Tagging DB and Redis..."
docker pull mysql:8.0
docker tag mysql:8.0 $REGISTRY/$PROJECT:db
docker tag mysql:8.0 $REGISTRY/$PROJECT:db-$VERSION

docker pull redis:alpine
docker tag redis:alpine $REGISTRY/$PROJECT:redis
docker tag redis:alpine $REGISTRY/$PROJECT:redis-$VERSION

# Push Images
echo "Pushing images to Docker Hub..."
docker push $REGISTRY/$PROJECT:app
docker push $REGISTRY/$PROJECT:app-$VERSION
docker push $REGISTRY/$PROJECT:web
docker push $REGISTRY/$PROJECT:web-$VERSION
docker push $REGISTRY/$PROJECT:db
docker push $REGISTRY/$PROJECT:db-$VERSION
docker push $REGISTRY/$PROJECT:redis
docker push $REGISTRY/$PROJECT:redis-$VERSION

echo "Done! All images pushed successfully."
