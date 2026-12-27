[Overview](../../README.md) / [Layers](../../layers.md) / Layer 127

# Layer 127

Compared with layer 126

* Date : 2021-03-26
* Source : [tdlib/td](https://raw.githubusercontent.com/tdlib/td/26dc0ad9300a0fc30197d1d88e91f5e4e0cc128c/td/generate/scheme/telegram_api.tl)
* Files : `telegram_api.tl` , `mtproto_api.tl`
* Previous : [Layer 126](../../layer/126/README.md)
* Next : [Layer 128](../../layer/128/README.md)
* LiveProto TL : [tl.liveproto.dev/layer/127/](https://tl.liveproto.dev/layer/127/)

## Methods `+4 ~5 -1`

### Added 4

```diff
+ http_wait#9299359f max_delay:int wait_after:int max_wait:int = HttpWait;
+ phone.saveDefaultGroupCallJoinAs#575e1f8c peer:InputPeer join_as:InputPeer = Bool;
+ phone.startScheduledGroupCall#5680e342 call:InputGroupCall = Updates;
+ phone.toggleGroupCallStartSubscription#219c34e6 call:InputGroupCall subscribed:Bool = Updates;
```

[`phone.saveDefaultGroupCallJoinAs`](../../method/phone.saveDefaultGroupCallJoinAs/README.md) , [`phone.startScheduledGroupCall`](../../method/phone.startScheduledGroupCall/README.md) , [`phone.toggleGroupCallStartSubscription`](../../method/phone.toggleGroupCallStartSubscription/README.md)

### Changed 5

```diff
- payments.getPaymentForm#99f09745 msg_id:int = payments.PaymentForm;
+ payments.getPaymentForm#8a333c8d flags:# peer:InputPeer msg_id:int theme_params:flags.0?DataJSON = payments.PaymentForm;
- payments.getPaymentReceipt#a092a980 msg_id:int = payments.PaymentReceipt;
+ payments.getPaymentReceipt#2478d1cc peer:InputPeer msg_id:int = payments.PaymentReceipt;
- payments.sendPaymentForm#2b8879b3 flags:# msg_id:int requested_info_id:flags.0?string shipping_option_id:flags.1?string credentials:InputPaymentCredentials = payments.PaymentResult;
+ payments.sendPaymentForm#30c3bc9d flags:# form_id:long peer:InputPeer msg_id:int requested_info_id:flags.0?string shipping_option_id:flags.1?string credentials:InputPaymentCredentials tip_amount:flags.2?long = payments.PaymentResult;
- payments.validateRequestedInfo#770a8e74 flags:# save:flags.0?true msg_id:int info:PaymentRequestedInfo = payments.ValidatedRequestedInfo;
+ payments.validateRequestedInfo#db103170 flags:# save:flags.0?true peer:InputPeer msg_id:int info:PaymentRequestedInfo = payments.ValidatedRequestedInfo;
- phone.createGroupCall#bd3dabe0 peer:InputPeer random_id:int = Updates;
+ phone.createGroupCall#48cdc6d8 flags:# peer:InputPeer random_id:int title:flags.0?string schedule_date:flags.1?int = Updates;
```

[`payments.getPaymentForm`](../../method/payments.getPaymentForm/README.md) , [`payments.getPaymentReceipt`](../../method/payments.getPaymentReceipt/README.md) , [`payments.sendPaymentForm`](../../method/payments.sendPaymentForm/README.md) , [`payments.validateRequestedInfo`](../../method/payments.validateRequestedInfo/README.md) , [`phone.createGroupCall`](../../method/phone.createGroupCall/README.md)

### Removed 1

```diff
- req_pq#60469778 nonce:int128 = ResPQ;
```

[`req_pq`](../../method/req_pq/README.md)

## Constructors `+4 ~9 -4`

### Added 4

```diff
+ botInlineMessageMediaInvoice#354a9b09 flags:# shipping_address_requested:flags.1?true test:flags.3?true title:string description:string photo:flags.0?WebDocument currency:string total_amount:long reply_markup:flags.2?ReplyMarkup = BotInlineMessage;
+ gzip_packed#3072cfa1 packed_data:string = GzipPacked;
+ inputBotInlineMessageMediaInvoice#d7e78225 flags:# title:string description:string photo:flags.0?InputWebDocument invoice:Invoice payload:bytes provider:string provider_data:DataJSON reply_markup:flags.2?ReplyMarkup = InputBotInlineMessage;
+ messageActionGroupCallScheduled#b3a07661 call:InputGroupCall schedule_date:int = MessageAction;
```

[`botInlineMessageMediaInvoice`](../../constructor/botInlineMessageMediaInvoice/README.md) , [`inputBotInlineMessageMediaInvoice`](../../constructor/inputBotInlineMessageMediaInvoice/README.md) , [`messageActionGroupCallScheduled`](../../constructor/messageActionGroupCallScheduled/README.md)

### Changed 9

```diff
- chatPhoto#d20b9f3c flags:# has_video:flags.0?true photo_small:FileLocation photo_big:FileLocation dc_id:int = ChatPhoto;
+ chatPhoto#4790ee05 flags:# has_video:flags.0?true photo_small:FileLocation photo_big:FileLocation stripped_thumb:flags.1?bytes dc_id:int = ChatPhoto;
- groupCall#c0c2052e flags:# join_muted:flags.1?true can_change_join_muted:flags.2?true join_date_asc:flags.6?true id:long access_hash:long participants_count:int params:flags.0?DataJSON title:flags.3?string stream_dc_id:flags.4?int record_start_date:flags.5?int version:int = GroupCall;
+ groupCall#c95c6654 flags:# join_muted:flags.1?true can_change_join_muted:flags.2?true join_date_asc:flags.6?true schedule_start_subscribed:flags.8?true id:long access_hash:long participants_count:int params:flags.0?DataJSON title:flags.3?string stream_dc_id:flags.4?int record_start_date:flags.5?int schedule_date:flags.7?int version:int = GroupCall;
- groupCallParticipant#19adba89 flags:# muted:flags.0?true left:flags.1?true can_self_unmute:flags.2?true just_joined:flags.4?true versioned:flags.5?true min:flags.8?true muted_by_you:flags.9?true volume_by_admin:flags.10?true self:flags.12?true peer:Peer date:int active_date:flags.3?int source:int volume:flags.7?int about:flags.11?string raise_hand_rating:flags.13?long = GroupCallParticipant;
+ groupCallParticipant#b96b25ee flags:# muted:flags.0?true left:flags.1?true can_self_unmute:flags.2?true just_joined:flags.4?true versioned:flags.5?true min:flags.8?true muted_by_you:flags.9?true volume_by_admin:flags.10?true self:flags.12?true peer:Peer date:int active_date:flags.3?int source:int volume:flags.7?int about:flags.11?string raise_hand_rating:flags.13?long params:flags.6?DataJSON = GroupCallParticipant;
- inputMediaInvoice#f4e096c3 flags:# title:string description:string photo:flags.0?InputWebDocument invoice:Invoice payload:bytes provider:string provider_data:DataJSON start_param:string = InputMedia;
+ inputMediaInvoice#d9799874 flags:# title:string description:string photo:flags.0?InputWebDocument invoice:Invoice payload:bytes provider:string provider_data:DataJSON start_param:flags.1?string = InputMedia;
- invoice#c30aa358 flags:# test:flags.0?true name_requested:flags.1?true phone_requested:flags.2?true email_requested:flags.3?true shipping_address_requested:flags.4?true flexible:flags.5?true phone_to_provider:flags.6?true email_to_provider:flags.7?true currency:string prices:Vector<LabeledPrice> = Invoice;
+ invoice#cd886e0 flags:# test:flags.0?true name_requested:flags.1?true phone_requested:flags.2?true email_requested:flags.3?true shipping_address_requested:flags.4?true flexible:flags.5?true phone_to_provider:flags.6?true email_to_provider:flags.7?true currency:string prices:Vector<LabeledPrice> max_tip_amount:flags.8?long suggested_tip_amounts:flags.8?Vector<long> = Invoice;
- payments.paymentForm#3f56aea3 flags:# can_save_credentials:flags.2?true password_missing:flags.3?true bot_id:int invoice:Invoice provider_id:int url:string native_provider:flags.4?string native_params:flags.4?DataJSON saved_info:flags.0?PaymentRequestedInfo saved_credentials:flags.1?PaymentSavedCredentials users:Vector<User> = payments.PaymentForm;
+ payments.paymentForm#8d0b2415 flags:# can_save_credentials:flags.2?true password_missing:flags.3?true form_id:long bot_id:int invoice:Invoice provider_id:int url:string native_provider:flags.4?string native_params:flags.4?DataJSON saved_info:flags.0?PaymentRequestedInfo saved_credentials:flags.1?PaymentSavedCredentials users:Vector<User> = payments.PaymentForm;
- payments.paymentReceipt#500911e1 flags:# date:int bot_id:int invoice:Invoice provider_id:int info:flags.0?PaymentRequestedInfo shipping:flags.1?ShippingOption currency:string total_amount:long credentials_title:string users:Vector<User> = payments.PaymentReceipt;
+ payments.paymentReceipt#10b555d0 flags:# date:int bot_id:int provider_id:int title:string description:string photo:flags.2?WebDocument invoice:Invoice info:flags.0?PaymentRequestedInfo shipping:flags.1?ShippingOption tip_amount:flags.3?long currency:string total_amount:long credentials_title:string users:Vector<User> = payments.PaymentReceipt;
- stickerSet#40e237a8 flags:# archived:flags.1?true official:flags.2?true masks:flags.3?true animated:flags.5?true installed_date:flags.0?int id:long access_hash:long title:string short_name:string thumbs:flags.4?Vector<PhotoSize> thumb_dc_id:flags.4?int count:int hash:int = StickerSet;
+ stickerSet#d7df217a flags:# archived:flags.1?true official:flags.2?true masks:flags.3?true animated:flags.5?true installed_date:flags.0?int id:long access_hash:long title:string short_name:string thumbs:flags.4?Vector<PhotoSize> thumb_dc_id:flags.4?int thumb_version:flags.4?int count:int hash:int = StickerSet;
- userProfilePhoto#69d3ab26 flags:# has_video:flags.0?true photo_id:long photo_small:FileLocation photo_big:FileLocation dc_id:int = UserProfilePhoto;
+ userProfilePhoto#cc656077 flags:# has_video:flags.0?true photo_id:long photo_small:FileLocation photo_big:FileLocation stripped_thumb:flags.1?bytes dc_id:int = UserProfilePhoto;
```

[`chatPhoto`](../../constructor/chatPhoto/README.md) , [`groupCall`](../../constructor/groupCall/README.md) , [`groupCallParticipant`](../../constructor/groupCallParticipant/README.md) , [`inputMediaInvoice`](../../constructor/inputMediaInvoice/README.md) , [`invoice`](../../constructor/invoice/README.md) , [`payments.paymentForm`](../../constructor/payments.paymentForm/README.md) , [`payments.paymentReceipt`](../../constructor/payments.paymentReceipt/README.md) , [`stickerSet`](../../constructor/stickerSet/README.md) , [`userProfilePhoto`](../../constructor/userProfilePhoto/README.md)

### Removed 4

```diff
- http_wait#9299359f max_delay:int wait_after:int max_wait:int = HttpWait;
- null#56730bcc = Null;
- p_q_inner_data#83c95aec pq:string p:string q:string nonce:int128 server_nonce:int128 new_nonce:int256 = P_Q_inner_data;
- p_q_inner_data_temp#3c6a84d4 pq:string p:string q:string nonce:int128 server_nonce:int128 new_nonce:int256 expires_in:int = P_Q_inner_data;
```

[`http_wait`](../../constructor/http_wait/README.md) , [`null`](../../constructor/null/README.md) , [`p_q_inner_data`](../../constructor/p_q_inner_data/README.md) , [`p_q_inner_data_temp`](../../constructor/p_q_inner_data_temp/README.md)

## Types `+1 -2`

### Added 1

`GzipPacked`

### Removed 2

[`HttpWait`](../../type/HttpWait/README.md) , [`Null`](../../type/Null/README.md)
