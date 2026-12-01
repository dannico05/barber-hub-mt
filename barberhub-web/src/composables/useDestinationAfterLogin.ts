import { useRoute } from 'vue-router'

import { OPERATOR_HOME_PATH, safeRedirect } from '@/router/guard'
import { useAccountStore } from '@/stores/account'
import { useActiveShopStore } from '@/stores/activeShop'

/**
 * Where a person goes once they are in (after signing in, or after the mandatory password change).
 * A valid `redirect` (checked in #75) is respected as is. Without one, staff go to the shop selector
 * (UP-08) and everyone else to «/». If the shops cannot be loaded, the destination is still «/». A platform operator
 * has no shops to choose from: they enter their own frame (RF-55).
 */
export function useDestinationAfterLogin(): () => Promise<string> {
  const route = useRoute()
  const activeShop = useActiveShopStore()
  const account = useAccountStore()

  return async () => {
    const redirect = safeRedirect(route.query.redirect)
    if (redirect !== '/') return redirect
    if (account.platformOperator === true) return OPERATOR_HOME_PATH
    await activeShop.loadStaffShops()
    return activeShop.status === 'ready' && activeShop.shops.length > 0 ? '/negocios' : '/'
  }
}
