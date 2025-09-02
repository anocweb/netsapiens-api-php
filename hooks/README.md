# Git Hooks

This directory contains git hooks for the project.

## Setup

To install the hooks, run:

```bash
cp hooks/* .git/hooks/
chmod +x .git/hooks/*
```

## Available Hooks

- **pre-commit**: Runs PHP-CS-Fixer, PHPStan, and PHPUnit before each commit