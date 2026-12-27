[Overview](../../README.md) / [Constructors](../../constructors.md) / [global](../../constructors.md#global) / messageActionStarGiftUnique

# messageActionStarGiftUnique

A gift was upgraded to a collectible gift

```tl
messageActionStarGiftUnique#7e1c1187 flags:# upgrade:flags.0?true transferred:flags.1?true saved:flags.2?true refunded:flags.5?true prepaid_upgrade:flags.11?true assigned:flags.13?true from_offer:flags.14?true craft:flags.16?true name_hidden:flags.17?true gift:StarGift can_export_at:flags.3?int transfer_stars:flags.4?long from_id:flags.6?Peer peer:flags.7?Peer saved_id:flags.7?long resale_amount:flags.8?StarsAmount can_transfer_at:flags.9?int can_resell_at:flags.10?int drop_original_details_stars:flags.12?long can_craft_at:flags.15?int message:flags.18?TextWithEntities = MessageAction;
```

* ID : `#7e1c1187`
* Schema : API , Layer 233
* Added : [Layer 196](../../layer/196/README.md)
* LiveProto TL : [tl.liveproto.dev/constructor/messageActionStarGiftUnique/](https://tl.liveproto.dev/constructor/messageActionStarGiftUnique/)
* Telegram docs : [core.telegram.org/constructor/messageActionStarGiftUnique](https://core.telegram.org/constructor/messageActionStarGiftUnique)

## Parameters

| Name | Type | Presence | Description |
| --- | --- | --- | --- |
| `flags` | `#` | Bit field | Flags, see TL conditional fields |
| `upgrade` | `true` | Flag `flags.0` | If set, this collectible was upgraded to a collectible gift from a previously received or sent (depending on the out flag of the containing [messageService](../../constructor/messageService/README.md)) non-collectible gift |
| `transferred` | `true` | Flag `flags.1` | If set, this collectible was transferred (either to the current user or by the current user to the other user in the private chat, depending on the out flag of the containing [messageService](../../constructor/messageService/README.md)) |
| `saved` | `true` | Flag `flags.2` | If set, this gift is visible on the user or channel's profile page; can only be set for the receiver of a gift |
| `refunded` | `true` | Flag `flags.5` | This gift was upgraded to a collectible gift and then re-downgraded to a regular gift because a request to refund the payment related to the upgrade was made, and the money was returned |
| `prepaid_upgrade` | `true` | Flag `flags.11` | The sender has pre-paid for the upgrade of this gift to a collectible gift |
| `assigned` | `true` | Flag `flags.13` | This collectible gift was linked from the TON blockchain to a Telegram profile |
| `from_offer` | `true` | Flag `flags.14` | This collectible gift was transferred after a purchase offer was accepted |
| `craft` | `true` | Flag `flags.16` | This collectible gift was obtained by crafting |
| `name_hidden` | `true` | Flag `flags.17` |  |
| `gift` | [`StarGift`](../../type/StarGift/README.md) | Required | The collectible gift |
| `can_export_at` | `int` | Optional `flags.3` | If set, indicates that the current gift can't be exported to the TON blockchain yet: the owner will be able to export it at the specified unixtime |
| `transfer_stars` | `long` | Optional `flags.4` | If set, indicates that the gift can be transferred to another user by paying the specified amount of stars |
| `from_id` | [`Peer`](../../type/Peer/README.md) | Optional `flags.6` | Sender of the gift (unset for anonymous gifts) |
| `peer` | [`Peer`](../../type/Peer/README.md) | Optional `flags.7` | Receiver of the gift |
| `saved_id` | `long` | Optional `flags.7` | For channel gifts, ID to use in [inputSavedStarGiftChat](../../constructor/inputSavedStarGiftChat/README.md) constructors |
| `resale_amount` | [`StarsAmount`](../../type/StarsAmount/README.md) | Optional `flags.8` | Resale price of the gift |
| `can_transfer_at` | `int` | Optional `flags.9` | If set, indicates that the current gift can't be transferred yet: the owner will be able to transfer it at the specified unixtime |
| `can_resell_at` | `int` | Optional `flags.10` | If set, indicates that the current gift can't be resold yet: the owner will be able to put it up for sale at the specified unixtime |
| `drop_original_details_stars` | `long` | Optional `flags.12` | If set, the [starGiftAttributeOriginalDetails](../../constructor/starGiftAttributeOriginalDetails/README.md) attribute of this gift may be removed by paying the specified amount of stars, see here for the full flow |
| `can_craft_at` | `int` | Optional `flags.15` | If set, this gift can be used for crafting only starting from the specified unixtime |
| `message` | [`TextWithEntities`](../../type/TextWithEntities/README.md) | Optional `flags.18` |  |

## Type

[`MessageAction`](../../type/MessageAction/README.md)

Other constructors of this type : [`messageActionEmpty`](../../constructor/messageActionEmpty/README.md) , [`messageActionChatCreate`](../../constructor/messageActionChatCreate/README.md) , [`messageActionChatEditTitle`](../../constructor/messageActionChatEditTitle/README.md) , [`messageActionChatEditPhoto`](../../constructor/messageActionChatEditPhoto/README.md) , [`messageActionChatDeletePhoto`](../../constructor/messageActionChatDeletePhoto/README.md) , [`messageActionChatAddUser`](../../constructor/messageActionChatAddUser/README.md) , [`messageActionChatDeleteUser`](../../constructor/messageActionChatDeleteUser/README.md) , [`messageActionChatJoinedByLink`](../../constructor/messageActionChatJoinedByLink/README.md) , [`messageActionChannelCreate`](../../constructor/messageActionChannelCreate/README.md) , [`messageActionChatMigrateTo`](../../constructor/messageActionChatMigrateTo/README.md) , [`messageActionChannelMigrateFrom`](../../constructor/messageActionChannelMigrateFrom/README.md) , [`messageActionPinMessage`](../../constructor/messageActionPinMessage/README.md) , [`messageActionHistoryClear`](../../constructor/messageActionHistoryClear/README.md) , [`messageActionGameScore`](../../constructor/messageActionGameScore/README.md) , [`messageActionPaymentSentMe`](../../constructor/messageActionPaymentSentMe/README.md) , [`messageActionPaymentSent`](../../constructor/messageActionPaymentSent/README.md) , [`messageActionPhoneCall`](../../constructor/messageActionPhoneCall/README.md) , [`messageActionScreenshotTaken`](../../constructor/messageActionScreenshotTaken/README.md) , [`messageActionCustomAction`](../../constructor/messageActionCustomAction/README.md) , [`messageActionBotAllowed`](../../constructor/messageActionBotAllowed/README.md) , [`messageActionSecureValuesSentMe`](../../constructor/messageActionSecureValuesSentMe/README.md) , [`messageActionSecureValuesSent`](../../constructor/messageActionSecureValuesSent/README.md) , [`messageActionContactSignUp`](../../constructor/messageActionContactSignUp/README.md) , [`messageActionGeoProximityReached`](../../constructor/messageActionGeoProximityReached/README.md) , [`messageActionGroupCall`](../../constructor/messageActionGroupCall/README.md) , [`messageActionInviteToGroupCall`](../../constructor/messageActionInviteToGroupCall/README.md) , [`messageActionSetMessagesTTL`](../../constructor/messageActionSetMessagesTTL/README.md) , [`messageActionGroupCallScheduled`](../../constructor/messageActionGroupCallScheduled/README.md) , [`messageActionSetChatTheme`](../../constructor/messageActionSetChatTheme/README.md) , [`messageActionChatJoinedByRequest`](../../constructor/messageActionChatJoinedByRequest/README.md) , [`messageActionWebViewDataSentMe`](../../constructor/messageActionWebViewDataSentMe/README.md) , [`messageActionWebViewDataSent`](../../constructor/messageActionWebViewDataSent/README.md) , [`messageActionGiftPremium`](../../constructor/messageActionGiftPremium/README.md) , [`messageActionTopicCreate`](../../constructor/messageActionTopicCreate/README.md) , [`messageActionTopicEdit`](../../constructor/messageActionTopicEdit/README.md) , [`messageActionSuggestProfilePhoto`](../../constructor/messageActionSuggestProfilePhoto/README.md) , [`messageActionRequestedPeer`](../../constructor/messageActionRequestedPeer/README.md) , [`messageActionSetChatWallPaper`](../../constructor/messageActionSetChatWallPaper/README.md) , [`messageActionGiftCode`](../../constructor/messageActionGiftCode/README.md) , [`messageActionGiveawayLaunch`](../../constructor/messageActionGiveawayLaunch/README.md) , [`messageActionGiveawayResults`](../../constructor/messageActionGiveawayResults/README.md) , [`messageActionBoostApply`](../../constructor/messageActionBoostApply/README.md) , [`messageActionRequestedPeerSentMe`](../../constructor/messageActionRequestedPeerSentMe/README.md) , [`messageActionPaymentRefunded`](../../constructor/messageActionPaymentRefunded/README.md) , [`messageActionGiftStars`](../../constructor/messageActionGiftStars/README.md) , [`messageActionPrizeStars`](../../constructor/messageActionPrizeStars/README.md) , [`messageActionStarGift`](../../constructor/messageActionStarGift/README.md) , [`messageActionPaidMessagesRefunded`](../../constructor/messageActionPaidMessagesRefunded/README.md) , [`messageActionPaidMessagesPrice`](../../constructor/messageActionPaidMessagesPrice/README.md) , [`messageActionConferenceCall`](../../constructor/messageActionConferenceCall/README.md) , [`messageActionTodoCompletions`](../../constructor/messageActionTodoCompletions/README.md) , [`messageActionTodoAppendTasks`](../../constructor/messageActionTodoAppendTasks/README.md) , [`messageActionSuggestedPostApproval`](../../constructor/messageActionSuggestedPostApproval/README.md) , [`messageActionSuggestedPostSuccess`](../../constructor/messageActionSuggestedPostSuccess/README.md) , [`messageActionSuggestedPostRefund`](../../constructor/messageActionSuggestedPostRefund/README.md) , [`messageActionGiftTon`](../../constructor/messageActionGiftTon/README.md) , [`messageActionSuggestBirthday`](../../constructor/messageActionSuggestBirthday/README.md) , [`messageActionStarGiftPurchaseOffer`](../../constructor/messageActionStarGiftPurchaseOffer/README.md) , [`messageActionStarGiftPurchaseOfferDeclined`](../../constructor/messageActionStarGiftPurchaseOfferDeclined/README.md) , [`messageActionNewCreatorPending`](../../constructor/messageActionNewCreatorPending/README.md) , [`messageActionChangeCreator`](../../constructor/messageActionChangeCreator/README.md) , [`messageActionNoForwardsToggle`](../../constructor/messageActionNoForwardsToggle/README.md) , [`messageActionNoForwardsRequest`](../../constructor/messageActionNoForwardsRequest/README.md) , [`messageActionPollAppendAnswer`](../../constructor/messageActionPollAppendAnswer/README.md) , [`messageActionPollDeleteAnswer`](../../constructor/messageActionPollDeleteAnswer/README.md) , [`messageActionManagedBotCreated`](../../constructor/messageActionManagedBotCreated/README.md) , [`messageActionChangeCommunity`](../../constructor/messageActionChangeCommunity/README.md) , [`messageActionChatJoinedViaCommunity`](../../constructor/messageActionChatJoinedViaCommunity/README.md) , [`messageActionGramTransfer`](../../constructor/messageActionGramTransfer/README.md) , [`messageActionWalletTonConnectRequest`](../../constructor/messageActionWalletTonConnectRequest/README.md) , [`messageActionNoPaidMessagesTokenUsed`](../../constructor/messageActionNoPaidMessagesTokenUsed/README.md)

## Related

[`messageActionGiftStars`](../../constructor/messageActionGiftStars/README.md) , [`messageActionStarGift`](../../constructor/messageActionStarGift/README.md) , [`messageActionStarGiftPurchaseOffer`](../../constructor/messageActionStarGiftPurchaseOffer/README.md) , [`messageActionStarGiftPurchaseOfferDeclined`](../../constructor/messageActionStarGiftPurchaseOfferDeclined/README.md) , [`starGiftUnique`](../../constructor/starGiftUnique/README.md) , [`messageActionGiftCode`](../../constructor/messageActionGiftCode/README.md) , [`messageActionGiftPremium`](../../constructor/messageActionGiftPremium/README.md) , [`messageActionGiftTon`](../../constructor/messageActionGiftTon/README.md)

## Layer history

* [Layer 229](../../layer/229/README.md) : Changed
* [Layer 222](../../layer/222/README.md) : Changed
* [Layer 220](../../layer/220/README.md) : Changed
* [Layer 216](../../layer/216/README.md) : Changed
* [Layer 215](../../layer/215/README.md) : Changed
* [Layer 212](../../layer/212/README.md) : Changed
* [Layer 211](../../layer/211/README.md) : Changed
* [Layer 203](../../layer/203/README.md) : Changed
* [Layer 198](../../layer/198/README.md) : Changed
* [Layer 196](../../layer/196/README.md) : Added
