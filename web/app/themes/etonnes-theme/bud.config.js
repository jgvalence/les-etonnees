import {defineConfig} from '@roots/bud'

export default defineConfig(async (bud) => {
  bud
    .entry('app', ['@scripts/app', '@styles/app'])
    .setPublicPath('/app/themes/etonnes-theme/public/')
    .minimize(bud.isProduction)
})
