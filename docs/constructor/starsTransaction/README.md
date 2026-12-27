[Overview](../../README.md) / [Constructors](../../constructors.md) / [global](../../constructors.md#global) / starsTransaction

# starsTransaction

Represents a Telegram Stars or TON transaction

```tl
starsTransaction#13659eb0 flags:# refund:flags.3?true pending:flags.4?true failed:flags.6?true gift:flags.10?true reaction:flags.11?true stargift_upgrade:flags.18?true business_transfer:flags.21?true stargift_resale:flags.22?true posts_search:flags.24?true stargift_prepaid_upgrade:flags.25?true stargift_drop_original_details:flags.26?true phonegroup_message:flags.27?true stargift_auction_bid:flags.28?true offer:flags.29?true id:string amount:StarsAmount date:int peer:StarsTransactionPeer title:flags.0?string description:flags.1?string photo:flags.2?WebDocument transaction_date:flags.5?int transaction_url:flags.5?string bot_payload:flags.7?bytes msg_id:flags.8?int extended_media:flags.9?Vector<MessageMedia> subscription_period:flags.12?int giveaway_post_id:flags.13?int stargift:flags.14?StarGift floodskip_number:flags.15?int starref_commission_permille:flags.16?int starref_peer:flags.17?Peer starref_amount:flags.17?StarsAmount paid_messages:flags.19?int premium_gift_months:flags.20?int ads_proceeds_from_date:flags.23?int ads_proceeds_to_date:flags.23?int = StarsTransaction;
```

* ID : `#13659eb0`
* Schema : API , Layer 233
* Added : [Layer 181](../../layer/181/README.md)
* LiveProto TL : [tl.liveproto.dev/constructor/starsTransaction/](https://tl.liveproto.dev/constructor/starsTransaction/)
* Telegram docs : [core.telegram.org/constructor/starsTransaction](https://core.telegram.org/constructor/starsTransaction)

## Parameters

| Name | Type | Presence | Description |
| --- | --- | --- | --- |
| `flags` | `#` | Bit field | Flags, see TL conditional fields |
| `refund` | `true` | Flag `flags.3` | Whether this transaction is a refund |
| `pending` | `true` | Flag `flags.4` | The transaction is currently pending |
| `failed` | `true` | Flag `flags.6` | This transaction has failed |
| `gift` | `true` | Flag `flags.10` | This transaction was a gift from the user in peer.peer |
| `reaction` | `true` | Flag `flags.11` | This transaction is a paid reaction |
| `stargift_upgrade` | `true` | Flag `flags.18` | This transaction pays for the upgrade of a gift to a collectible gift |
| `business_transfer` | `true` | Flag `flags.21` | This transaction transfers stars from the balance of a user account connected to a business bot, to the balance of the business bot, see here for more info |
| `stargift_resale` | `true` | Flag `flags.22` | This transaction is related to the resale of a collectible gift |
| `posts_search` | `true` | Flag `flags.24` | Represents payment for a paid global post search |
| `stargift_prepaid_upgrade` | `true` | Flag `flags.25` | Represents payment for a separate prepaid upgrade of a gift |
| `stargift_drop_original_details` | `true` | Flag `flags.26` | Represents payment for the removal of the [starGiftAttributeOriginalDetails](../../constructor/starGiftAttributeOriginalDetails/README.md) attribute from a gift, see here for the full flow |
| `phonegroup_message` | `true` | Flag `flags.27` | Represents payment for a paid text message sent during a group call or live video stream |
| `stargift_auction_bid` | `true` | Flag `flags.28` | Represents payment for placing a collectible gift auction bid |
| `offer` | `true` | Flag `flags.29` | Represents payment for a collectible gift purchase offer |
| `id` | `string` | Required | Transaction ID |
| `amount` | [`StarsAmount`](../../type/StarsAmount/README.md) | Required | Amount of Telegram Stars or TON |
| `date` | `int` | Required | Date of the transaction (unixtime) |
| `peer` | [`StarsTransactionPeer`](../../type/StarsTransactionPeer/README.md) | Required | Source of the incoming transaction, or its recipient for outgoing transactions |
| `title` | `string` | Optional `flags.0` | For transactions with bots, title of the bought product |
| `description` | `string` | Optional `flags.1` | For transactions with bots, description of the bought product |
| `photo` | [`WebDocument`](../../type/WebDocument/README.md) | Optional `flags.2` | For transactions with bots, photo of the bought product |
| `transaction_date` | `int` | Optional `flags.5` | If neither pending nor failed are set, the transaction was completed successfully, and this field will contain the point in time (Unix timestamp) when the withdrawal was completed successfully |
| `transaction_url` | `string` | Optional `flags.5` | If neither pending nor failed are set, the transaction was completed successfully, and this field will contain a URL where the withdrawal transaction can be viewed |
| `bot_payload` | `bytes` | Optional `flags.7` | Bot specified invoice payload (i.e. the payload passed to [inputMediaInvoice](../../constructor/inputMediaInvoice/README.md) when creating the invoice) |
| `msg_id` | `int` | Optional `flags.8` | For paid media transactions , message ID of the paid media posted to peer.peer (can point to a deleted message; either way, extended\_media will always contain the bought media) |
| `extended_media` | `Vector<`[`MessageMedia`](../../type/MessageMedia/README.md)`>` | Optional `flags.9` | The purchased paid media |
| `subscription_period` | `int` | Optional `flags.12` | The number of seconds between consecutive Telegram Star debiting for Telegram Star subscriptions |
| `giveaway_post_id` | `int` | Optional `flags.13` | ID of the message containing the [messageMediaGiveaway](../../constructor/messageMediaGiveaway/README.md), for incoming star giveaway prizes |
| `stargift` | [`StarGift`](../../type/StarGift/README.md) | Optional `flags.14` | This transaction indicates a purchase or a sale (conversion back to Stars) of a gift |
| `floodskip_number` | `int` | Optional `flags.15` | This transaction is payment for paid bot broadcasts. Paid broadcasts are only allowed if the allow\_paid\_floodskip parameter of [messages.sendMessage](../../method/messages.sendMessage/README.md) and other message sending methods is set while trying to broadcast more than 30 messages per second to bot users. The integer value returned by this flag indicates the number of billed API calls |
| `starref_commission_permille` | `int` | Optional `flags.16` | This transaction is the receival (or refund) of an affiliate commission (i.e. this is the transaction received by the peer that created the referral link, flag 17 is for transactions made by users that imported the referral link) |
| `starref_peer` | [`Peer`](../../type/Peer/README.md) | Optional `flags.17` | For transactions made by referred users, the peer that received the affiliate commission |
| `starref_amount` | [`StarsAmount`](../../type/StarsAmount/README.md) | Optional `flags.17` | For transactions made by referred users, the amount of Telegram Stars received by the affiliate, can be negative for refunds |
| `paid_messages` | `int` | Optional `flags.19` | This transaction is related to the reception or transmission of a paid message |
| `premium_gift_months` | `int` | Optional `flags.20` | This transaction indicates the payment for a gifted Telegram Premium subscription |
| `ads_proceeds_from_date` | `int` | Optional `flags.23` | Indicates that this is payment for ad revenue from the specified unixtime (always set together with ads\_proceeds\_to\_date) |
| `ads_proceeds_to_date` | `int` | Optional `flags.23` | Indicates that this is payment for ad revenue to the specified unixtime |

## Type

[`StarsTransaction`](../../type/StarsTransaction/README.md)

## Related

[`inputStarsTransaction`](../../constructor/inputStarsTransaction/README.md) , [`starsTransactionPeer`](../../constructor/starsTransactionPeer/README.md) , [`starsTransactionPeerAds`](../../constructor/starsTransactionPeerAds/README.md) , [`starsTransactionPeerAPI`](../../constructor/starsTransactionPeerAPI/README.md) , [`starsTransactionPeerFragment`](../../constructor/starsTransactionPeerFragment/README.md) , [`starsTransactionPeerUnsupported`](../../constructor/starsTransactionPeerUnsupported/README.md) , [`starsTransactionPeerAppStore`](../../constructor/starsTransactionPeerAppStore/README.md) , [`starsTransactionPeerPlayMarket`](../../constructor/starsTransactionPeerPlayMarket/README.md)

## Layer history

* [Layer 219](../../layer/219/README.md) : Changed
* [Layer 218](../../layer/218/README.md) : Changed
* [Layer 217](../../layer/217/README.md) : Changed
* [Layer 215](../../layer/215/README.md) : Changed
* [Layer 212](../../layer/212/README.md) : Changed
* [Layer 211](../../layer/211/README.md) : Changed
* [Layer 206](../../layer/206/README.md) : Changed
* [Layer 203](../../layer/203/README.md) : Changed
* [Layer 202](../../layer/202/README.md) : Changed
* [Layer 200](../../layer/200/README.md) : Changed
* [Layer 196](../../layer/196/README.md) : Changed
* [Layer 195](../../layer/195/README.md) : Changed
* [Layer 192](../../layer/192/README.md) : Changed
* [Layer 189](../../layer/189/README.md) : Changed
* [Layer 187](../../layer/187/README.md) : Changed
* [Layer 186](../../layer/186/README.md) : Changed
* [Layer 185](../../layer/185/README.md) : Changed
* [Layer 183](../../layer/183/README.md) : Changed
* [Layer 182](../../layer/182/README.md) : Changed
* [Layer 181](../../layer/181/README.md) : Added
