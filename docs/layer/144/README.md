[Overview](../../README.md) / [Layers](../../layers.md) / Layer 144

# Layer 144

Compared with layer 143

* Date : 2022-08-03
* Source : [telegramdesktop/tdesktop](https://raw.githubusercontent.com/telegramdesktop/tdesktop/c5702f0887044dd6483dc7f031e66949cff993ee/Telegram/Resources/tl/api.tl)
* Files : `api.tl` , `mtproto.tl`
* Previous : [Layer 143](../../layer/143/README.md)
* Next : [Layer 145](../../layer/145/README.md)
* LiveProto TL : [tl.liveproto.dev/layer/144/](https://tl.liveproto.dev/layer/144/)

## Methods `+3 ~6 -1`

### Added 3

```diff
+ messages.getCustomEmojiDocuments#d9ab0f54 document_id:Vector<long> = Vector<Document>;
+ messages.getEmojiStickers#fbfca18f hash:long = messages.AllStickers;
+ messages.getFeaturedEmojiStickers#ecf6736 hash:long = messages.FeaturedStickers;
```

[`messages.getCustomEmojiDocuments`](../../method/messages.getCustomEmojiDocuments/README.md) , [`messages.getEmojiStickers`](../../method/messages.getEmojiStickers/README.md) , [`messages.getFeaturedEmojiStickers`](../../method/messages.getFeaturedEmojiStickers/README.md)

### Changed 6

```diff
- account.deleteAccount#418d4e0b reason:string = Bool;
+ account.deleteAccount#a2c0cf74 flags:# reason:string password:flags.0?InputCheckPasswordSRP = Bool;
- messages.getArchivedStickers#57f17692 flags:# masks:flags.0?true offset_id:long limit:int = messages.ArchivedStickers;
+ messages.getArchivedStickers#57f17692 flags:# masks:flags.0?true emojis:flags.1?true offset_id:long limit:int = messages.ArchivedStickers;
- messages.reorderStickerSets#78337739 flags:# masks:flags.0?true order:Vector<long> = Bool;
+ messages.reorderStickerSets#78337739 flags:# masks:flags.0?true emojis:flags.1?true order:Vector<long> = Bool;
- payments.assignAppStoreTransaction#fec13c6 flags:# restore:flags.0?true transaction_id:string receipt:bytes = Updates;
+ payments.assignAppStoreTransaction#80ed747d receipt:bytes purpose:InputStorePaymentPurpose = Updates;
- payments.assignPlayMarketTransaction#4faa4aed purchase_token:string = Updates;
+ payments.assignPlayMarketTransaction#dffd50d3 receipt:DataJSON purpose:InputStorePaymentPurpose = Updates;
- payments.canPurchasePremium#aa6a90c8 = Bool;
+ payments.canPurchasePremium#9fc19eb6 purpose:InputStorePaymentPurpose = Bool;
```

[`account.deleteAccount`](../../method/account.deleteAccount/README.md) , [`messages.getArchivedStickers`](../../method/messages.getArchivedStickers/README.md) , [`messages.reorderStickerSets`](../../method/messages.reorderStickerSets/README.md) , [`payments.assignAppStoreTransaction`](../../method/payments.assignAppStoreTransaction/README.md) , [`payments.assignPlayMarketTransaction`](../../method/payments.assignPlayMarketTransaction/README.md)

### Removed 1

```diff
- payments.restorePlayMarketReceipt#d164e36a receipt:bytes = Updates;
```

## Constructors `+13 ~5`

### Added 13

```diff
+ documentAttributeCustomEmoji#fd149899 flags:# free:flags.0?true alt:string stickerset:InputStickerSet = DocumentAttribute;
+ inputPrivacyKeyVoiceMessages#aee69d68 = InputPrivacyKey;
+ inputStickerSetPremiumGifts#c88b3b02 = InputStickerSet;
+ inputStorePaymentGiftPremium#616f7fe8 user_id:InputUser currency:string amount:long = InputStorePaymentPurpose;
+ inputStorePaymentPremiumSubscription#a6751e66 flags:# restore:flags.0?true = InputStorePaymentPurpose;
+ inputWebFileAudioAlbumThumbLocation#f46fe924 flags:# small:flags.2?true document:flags.0?InputDocument title:flags.1?string performer:flags.1?string = InputWebFileLocation;
+ messageActionGiftPremium#aba0f5c6 currency:string amount:long months:int = MessageAction;
+ messageEntityCustomEmoji#c8cf05f8 offset:int length:int document_id:long = MessageEntity;
+ paymentFormMethod#88f8f21b url:string title:string = PaymentFormMethod;
+ premiumGiftOption#74c34319 flags:# months:int currency:string amount:long bot_url:string store_product:flags.0?string = PremiumGiftOption;
+ privacyKeyVoiceMessages#697f414 = PrivacyKey;
+ stickerSetFullCovered#1aed5ee5 set:StickerSet packs:Vector<StickerPack> documents:Vector<Document> = StickerSetCovered;
+ updateReadFeaturedEmojiStickers#fb4c496c = Update;
```

[`documentAttributeCustomEmoji`](../../constructor/documentAttributeCustomEmoji/README.md) , [`inputPrivacyKeyVoiceMessages`](../../constructor/inputPrivacyKeyVoiceMessages/README.md) , [`inputStickerSetPremiumGifts`](../../constructor/inputStickerSetPremiumGifts/README.md) , [`inputStorePaymentGiftPremium`](../../constructor/inputStorePaymentGiftPremium/README.md) , [`inputStorePaymentPremiumSubscription`](../../constructor/inputStorePaymentPremiumSubscription/README.md) , [`inputWebFileAudioAlbumThumbLocation`](../../constructor/inputWebFileAudioAlbumThumbLocation/README.md) , [`messageActionGiftPremium`](../../constructor/messageActionGiftPremium/README.md) , [`messageEntityCustomEmoji`](../../constructor/messageEntityCustomEmoji/README.md) , [`paymentFormMethod`](../../constructor/paymentFormMethod/README.md) , [`privacyKeyVoiceMessages`](../../constructor/privacyKeyVoiceMessages/README.md) , [`stickerSetFullCovered`](../../constructor/stickerSetFullCovered/README.md) , [`updateReadFeaturedEmojiStickers`](../../constructor/updateReadFeaturedEmojiStickers/README.md)

### Changed 5

```diff
- messages.featuredStickers#84c02310 hash:long count:int sets:Vector<StickerSetCovered> unread:Vector<long> = messages.FeaturedStickers;
+ messages.featuredStickers#be382906 flags:# premium:flags.0?true hash:long count:int sets:Vector<StickerSetCovered> unread:Vector<long> = messages.FeaturedStickers;
- payments.paymentForm#b0133b37 flags:# can_save_credentials:flags.2?true password_missing:flags.3?true form_id:long bot_id:long title:string description:string photo:flags.5?WebDocument invoice:Invoice provider_id:long url:string native_provider:flags.4?string native_params:flags.4?DataJSON saved_info:flags.0?PaymentRequestedInfo saved_credentials:flags.1?PaymentSavedCredentials users:Vector<User> = payments.PaymentForm;
+ payments.paymentForm#a0058751 flags:# can_save_credentials:flags.2?true password_missing:flags.3?true form_id:long bot_id:long title:string description:string photo:flags.5?WebDocument invoice:Invoice provider_id:long url:string native_provider:flags.4?string native_params:flags.4?DataJSON additional_methods:flags.6?Vector<PaymentFormMethod> saved_info:flags.0?PaymentRequestedInfo saved_credentials:flags.1?Vector<PaymentSavedCredentials> users:Vector<User> = payments.PaymentForm;
- stickerSet#d7df217a flags:# archived:flags.1?true official:flags.2?true masks:flags.3?true animated:flags.5?true videos:flags.6?true installed_date:flags.0?int id:long access_hash:long title:string short_name:string thumbs:flags.4?Vector<PhotoSize> thumb_dc_id:flags.4?int thumb_version:flags.4?int count:int hash:int = StickerSet;
+ stickerSet#2dd14edc flags:# archived:flags.1?true official:flags.2?true masks:flags.3?true animated:flags.5?true videos:flags.6?true emojis:flags.7?true installed_date:flags.0?int id:long access_hash:long title:string short_name:string thumbs:flags.4?Vector<PhotoSize> thumb_dc_id:flags.4?int thumb_version:flags.4?int thumb_document_id:flags.8?long count:int hash:int = StickerSet;
- updateStickerSetsOrder#bb2d201 flags:# masks:flags.0?true order:Vector<long> = Update;
+ updateStickerSetsOrder#bb2d201 flags:# masks:flags.0?true emojis:flags.1?true order:Vector<long> = Update;
- userFull#8c72ea81 flags:# blocked:flags.0?true phone_calls_available:flags.4?true phone_calls_private:flags.5?true can_pin_message:flags.7?true has_scheduled:flags.12?true video_calls_available:flags.13?true id:long about:flags.1?string settings:PeerSettings profile_photo:flags.2?Photo notify_settings:PeerNotifySettings bot_info:flags.3?BotInfo pinned_msg_id:flags.6?int common_chats_count:int folder_id:flags.11?int ttl_period:flags.14?int theme_emoticon:flags.15?string private_forward_name:flags.16?string bot_group_admin_rights:flags.17?ChatAdminRights bot_broadcast_admin_rights:flags.18?ChatAdminRights = UserFull;
+ userFull#c4b1fc3f flags:# blocked:flags.0?true phone_calls_available:flags.4?true phone_calls_private:flags.5?true can_pin_message:flags.7?true has_scheduled:flags.12?true video_calls_available:flags.13?true voice_messages_forbidden:flags.20?true id:long about:flags.1?string settings:PeerSettings profile_photo:flags.2?Photo notify_settings:PeerNotifySettings bot_info:flags.3?BotInfo pinned_msg_id:flags.6?int common_chats_count:int folder_id:flags.11?int ttl_period:flags.14?int theme_emoticon:flags.15?string private_forward_name:flags.16?string bot_group_admin_rights:flags.17?ChatAdminRights bot_broadcast_admin_rights:flags.18?ChatAdminRights premium_gifts:flags.19?Vector<PremiumGiftOption> = UserFull;
```

[`messages.featuredStickers`](../../constructor/messages.featuredStickers/README.md) , [`payments.paymentForm`](../../constructor/payments.paymentForm/README.md) , [`stickerSet`](../../constructor/stickerSet/README.md) , [`updateStickerSetsOrder`](../../constructor/updateStickerSetsOrder/README.md) , [`userFull`](../../constructor/userFull/README.md)

## Types `+3`

### Added 3

`PremiumGiftOption`

[`InputStorePaymentPurpose`](../../type/InputStorePaymentPurpose/README.md) , [`PaymentFormMethod`](../../type/PaymentFormMethod/README.md)
