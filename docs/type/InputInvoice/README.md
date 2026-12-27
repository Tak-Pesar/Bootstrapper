[Overview](../../README.md) / [Types](../../types.md) / [global](../../types.md#global) / InputInvoice

# InputInvoice

An invoice

* Schema : API
* LiveProto TL : [tl.liveproto.dev/type/InputInvoice/](https://tl.liveproto.dev/type/InputInvoice/)
* Telegram docs : [core.telegram.org/type/InputInvoice](https://core.telegram.org/type/InputInvoice)

## Constructors

| Constructor | ID | Description |
| --- | --- | --- |
| [`inputInvoiceMessage`](../../constructor/inputInvoiceMessage/README.md) | `#c5b56859` | An invoice contained in a messageMediaInvoice message or paid media |
| [`inputInvoiceSlug`](../../constructor/inputInvoiceSlug/README.md) | `#c326caef` | An invoice slug taken from an invoice deep link or from the premium\_invoice\_slug app config parameter |
| [`inputInvoicePremiumGiftCode`](../../constructor/inputInvoicePremiumGiftCode/README.md) | `#98986c0d` | Used if the user wishes to start a channel/supergroup giveaway or send some giftcodes to members of a channel/supergroup, in exchange for boosts |
| [`inputInvoiceStars`](../../constructor/inputInvoiceStars/README.md) | `#65f00ce3` | Used to top up the Telegram Stars balance of the current account or someone else's account, or to start a Telegram Star giveaway |
| [`inputInvoiceChatInviteSubscription`](../../constructor/inputInvoiceChatInviteSubscription/README.md) | `#34e793f1` | Used to pay for a Telegram Star subscription |
| [`inputInvoiceStarGift`](../../constructor/inputInvoiceStarGift/README.md) | `#e8625e92` | Used to buy a Telegram Star Gift, see here for more info |
| [`inputInvoiceStarGiftUpgrade`](../../constructor/inputInvoiceStarGiftUpgrade/README.md) | `#4d818d5d` | Used to pay to upgrade a Gift to a collectible gift, see the collectible gifts documentation for more info on the full flow |
| [`inputInvoiceStarGiftTransfer`](../../constructor/inputInvoiceStarGiftTransfer/README.md) | `#4a5f5bd9` | Used to pay to transfer a collectible gift to another peer, see the gifts documentation for more info |
| [`inputInvoicePremiumGiftStars`](../../constructor/inputInvoicePremiumGiftStars/README.md) | `#dabab2ef` | Used to gift a Telegram Premium subscription to another user, paying with Telegram Stars |
| [`inputInvoiceBusinessBotTransferStars`](../../constructor/inputInvoiceBusinessBotTransferStars/README.md) | `#f4997e42` | Transfer stars from the balance of a user account connected to a business bot, to the balance of the business bot, see here for more info on the full… |
| [`inputInvoiceStarGiftResale`](../../constructor/inputInvoiceStarGiftResale/README.md) | `#e9b0c658` | Used to buy a collectible gift currently up on resale, see here for more info on the full flow |
| [`inputInvoiceStarGiftPrepaidUpgrade`](../../constructor/inputInvoiceStarGiftPrepaidUpgrade/README.md) | `#9a0b48b8` | Separately prepay for the upgrade of a gift |
| [`inputInvoicePremiumAuthCode`](../../constructor/inputInvoicePremiumAuthCode/README.md) | `#3e77f614` | Used to pay for login codes, in case of high cost of SMS verification codes for the user's country/provider, see here for more info |
| [`inputInvoiceStarGiftDropOriginalDetails`](../../constructor/inputInvoiceStarGiftDropOriginalDetails/README.md) | `#0923d8d1` | Used to pay for for the removal of the starGiftAttributeOriginalDetails attribute from a collectible gift, see here for the full flow |
| [`inputInvoiceStarGiftAuctionBid`](../../constructor/inputInvoiceStarGiftAuctionBid/README.md) | `#1ecafa10` | Used to place a bid in a collectible gift auction |

## Signature

```tl
inputInvoiceMessage#c5b56859 peer:InputPeer msg_id:int = InputInvoice;
inputInvoiceSlug#c326caef slug:string = InputInvoice;
inputInvoicePremiumGiftCode#98986c0d purpose:InputStorePaymentPurpose option:PremiumGiftCodeOption = InputInvoice;
inputInvoiceStars#65f00ce3 purpose:InputStorePaymentPurpose = InputInvoice;
inputInvoiceChatInviteSubscription#34e793f1 hash:string = InputInvoice;
inputInvoiceStarGift#e8625e92 flags:# hide_name:flags.0?true include_upgrade:flags.2?true peer:InputPeer gift_id:long message:flags.1?TextWithEntities = InputInvoice;
inputInvoiceStarGiftUpgrade#4d818d5d flags:# keep_original_details:flags.0?true stargift:InputSavedStarGift = InputInvoice;
inputInvoiceStarGiftTransfer#4a5f5bd9 stargift:InputSavedStarGift to_id:InputPeer = InputInvoice;
inputInvoicePremiumGiftStars#dabab2ef flags:# user_id:InputUser months:int message:flags.0?TextWithEntities = InputInvoice;
inputInvoiceBusinessBotTransferStars#f4997e42 bot:InputUser stars:long = InputInvoice;
inputInvoiceStarGiftResale#e9b0c658 flags:# ton:flags.0?true show_name:flags.2?true slug:string to_id:InputPeer message:flags.1?TextWithEntities = InputInvoice;
inputInvoiceStarGiftPrepaidUpgrade#9a0b48b8 peer:InputPeer hash:string = InputInvoice;
inputInvoicePremiumAuthCode#3e77f614 purpose:InputStorePaymentPurpose = InputInvoice;
inputInvoiceStarGiftDropOriginalDetails#923d8d1 stargift:InputSavedStarGift = InputInvoice;
inputInvoiceStarGiftAuctionBid#1ecafa10 flags:# hide_name:flags.0?true update_bid:flags.2?true peer:flags.3?InputPeer gift_id:long bid_amount:long message:flags.1?TextWithEntities = InputInvoice;
```

## Used by

### Accepted by 4

[`payments.getPaymentForm`](../../method/payments.getPaymentForm/README.md) , [`payments.sendPaymentForm`](../../method/payments.sendPaymentForm/README.md) , [`payments.sendStarsForm`](../../method/payments.sendStarsForm/README.md) , [`payments.validateRequestedInfo`](../../method/payments.validateRequestedInfo/README.md)

## Layer history

* [Layer 142](../../layer/142/README.md) : Added
