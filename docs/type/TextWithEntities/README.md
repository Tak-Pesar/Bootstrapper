[Overview](../../README.md) / [Types](../../types.md) / [global](../../types.md#global) / TextWithEntities

# TextWithEntities

Styled text with message entities

* Schema : API
* LiveProto TL : [tl.liveproto.dev/type/TextWithEntities/](https://tl.liveproto.dev/type/TextWithEntities/)
* Telegram docs : [core.telegram.org/type/TextWithEntities](https://core.telegram.org/type/TextWithEntities)

## Constructors

| Constructor | ID | Description |
| --- | --- | --- |
| [`textWithEntities`](../../constructor/textWithEntities/README.md) | `#751f3146` | Styled text with message entities |

## Signature

```tl
textWithEntities#751f3146 text:string entities:Vector<MessageEntity> = TextWithEntities;
```

## Used by

### Returned by 1

[`messages.summarizeText`](../../method/messages.summarizeText/README.md)

### Accepted by 7

[`bots.setCustomVerification`](../../method/bots.setCustomVerification/README.md) , [`contacts.addContact`](../../method/contacts.addContact/README.md) , [`contacts.updateContactNote`](../../method/contacts.updateContactNote/README.md) , [`messages.composeMessageWithAI`](../../method/messages.composeMessageWithAI/README.md) , [`messages.editFactCheck`](../../method/messages.editFactCheck/README.md) , [`messages.translateText`](../../method/messages.translateText/README.md) , [`phone.sendGroupCallMessage`](../../method/phone.sendGroupCallMessage/README.md)

### Contained in 32

[`aiComposeToneExample`](../../constructor/aiComposeToneExample/README.md) , [`botVerification`](../../constructor/botVerification/README.md) , [`botVerifierSettings`](../../constructor/botVerifierSettings/README.md) , [`chatlists.chatlistInvite`](../../constructor/chatlists.chatlistInvite/README.md) , [`dialogFilter`](../../constructor/dialogFilter/README.md) , [`dialogFilterChatlist`](../../constructor/dialogFilterChatlist/README.md) , [`factCheck`](../../constructor/factCheck/README.md) , [`groupCallMessage`](../../constructor/groupCallMessage/README.md) , [`inputInvoicePremiumGiftStars`](../../constructor/inputInvoicePremiumGiftStars/README.md) , [`inputInvoiceStarGift`](../../constructor/inputInvoiceStarGift/README.md) , [`inputInvoiceStarGiftAuctionBid`](../../constructor/inputInvoiceStarGiftAuctionBid/README.md) , [`inputInvoiceStarGiftResale`](../../constructor/inputInvoiceStarGiftResale/README.md) , [`inputPhoneContact`](../../constructor/inputPhoneContact/README.md) , [`inputPollAnswer`](../../constructor/inputPollAnswer/README.md) , [`inputStorePaymentPremiumGiftCode`](../../constructor/inputStorePaymentPremiumGiftCode/README.md) , [`messageActionGiftCode`](../../constructor/messageActionGiftCode/README.md) , [`messageActionGiftPremium`](../../constructor/messageActionGiftPremium/README.md) , [`messageActionStarGift`](../../constructor/messageActionStarGift/README.md) , [`messageActionStarGiftUnique`](../../constructor/messageActionStarGiftUnique/README.md) , [`messages.composedMessageWithAI`](../../constructor/messages.composedMessageWithAI/README.md) , [`messages.translateResult`](../../constructor/messages.translateResult/README.md) , [`payments.checkCanSendGiftResultFail`](../../constructor/payments.checkCanSendGiftResultFail/README.md) , [`pendingSuggestion`](../../constructor/pendingSuggestion/README.md) , [`poll`](../../constructor/poll/README.md) , [`pollAnswer`](../../constructor/pollAnswer/README.md) , [`savedStarGift`](../../constructor/savedStarGift/README.md) , [`sendMessageTextDraftAction`](../../constructor/sendMessageTextDraftAction/README.md) , [`starGiftAttributeOriginalDetails`](../../constructor/starGiftAttributeOriginalDetails/README.md) , [`starGiftAuctionAcquiredGift`](../../constructor/starGiftAuctionAcquiredGift/README.md) , [`todoItem`](../../constructor/todoItem/README.md) , [`todoList`](../../constructor/todoList/README.md) , [`userFull`](../../constructor/userFull/README.md)

## Layer history

* [Layer 152](../../layer/152/README.md) : Added
