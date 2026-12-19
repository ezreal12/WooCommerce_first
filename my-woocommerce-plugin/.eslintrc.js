module.exports = {
  extends: [
    'plugin:@wordpress/eslint-plugin/recommended',
    'plugin:prettier/recommended',
  ],
  parser: '@typescript-eslint/parser',
  parserOptions: {
    ecmaVersion: 2020,
    sourceType: 'module',
    ecmaFeatures: {
      jsx: true,
    },
  },
  settings: {
    react: {
      version: 'detect',
    },
  },
  rules: {
    // WordPress 규칙 커스터마이징
    '@wordpress/no-unsafe-wp-apis': 'warn',
    '@wordpress/dependency-group': 'error',

    // Prettier 충돌 방지
    'prettier/prettier': 'error',

    // TypeScript 규칙
    'no-unused-vars': 'off',
    '@typescript-eslint/no-unused-vars': ['error', { argsIgnorePattern: '^_' }],

    // React 규칙
    'react/prop-types': 'off', // TypeScript 사용 시 불필요
    'react/react-in-jsx-scope': 'off', // React 17+ 자동 import
  },
  overrides: [
    {
      files: ['*.ts', '*.tsx'],
      rules: {
        '@typescript-eslint/explicit-module-boundary-types': 'off',
      },
    },
  ],
};
