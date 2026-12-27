[Overview](../../README.md) / [Layers](../../layers.md) / Layer 181

# Layer 181

Compared with layer 180

* Date : 2024-05-30
* Source : [telegramdesktop/tdesktop](https://raw.githubusercontent.com/telegramdesktop/tdesktop/885dcf0b284d84971281922c8a51cd145f0b3aac/Telegram/SourceFiles/mtproto/scheme/api.tl)
* Files : `api.tl` , `mtproto.tl`
* Previous : [Layer 180](../../layer/180/README.md)
* Next : [Layer 182](../../layer/182/README.md)
* LiveProto TL : [tl.liveproto.dev/layer/181/](https://tl.liveproto.dev/layer/181/)

## Methods `+8`

### Added 8

```diff
+ messages.deleteFactCheck#d1da940c peer:InputPeer msg_id:int = Updates;
+ messages.editFactCheck#589ee75 peer:InputPeer msg_id:int text:TextWithEntities = Updates;
+ messages.getFactCheck#b9cdc5ee peer:InputPeer msg_id:Vector<int> = Vector<FactCheck>;
+ payments.getStarsStatus#104fcfa7 peer:InputPeer = payments.StarsStatus;
+ payments.getStarsTopupOptions#c00ec7d3 = Vector<StarsTopupOption>;
+ payments.getStarsTransactions#673ac2f9 flags:# inbound:flags.0?true outbound:flags.1?true peer:InputPeer offset:string = payments.StarsStatus;
+ payments.refundStarsCharge#25ae8f4a user_id:InputUser charge_id:string = Updates;
+ payments.sendStarsForm#2bb731d flags:# form_id:long invoice:InputInvoice = payments.PaymentResult;
```

[`messages.deleteFactCheck`](../../method/messages.deleteFactCheck/README.md) , [`messages.editFactCheck`](../../method/messages.editFactCheck/README.md) , [`messages.getFactCheck`](../../method/messages.getFactCheck/README.md) , [`payments.getStarsStatus`](../../method/payments.getStarsStatus/README.md) , [`payments.getStarsTopupOptions`](../../method/payments.getStarsTopupOptions/README.md) , [`payments.getStarsTransactions`](../../method/payments.getStarsTransactions/README.md) , [`payments.refundStarsCharge`](../../method/payments.refundStarsCharge/README.md) , [`payments.sendStarsForm`](../../method/payments.sendStarsForm/README.md)

## Constructors `+15 ~3`

### Added 15

```diff
+ factCheck#b89bfccf flags:# need_check:flags.0?true country:flags.1?string text:flags.1?TextWithEntities hash:long = FactCheck;
+ inputInvoiceStars#1da33ad8 option:StarsTopupOption = InputInvoice;
+ inputStorePaymentStars#4f0ee8df flags:# stars:long currency:string amount:long = InputStorePaymentPurpose;
+ payments.paymentFormStars#7bf6b15c flags:# form_id:long bot_id:long title:string description:string photo:flags.5?WebDocument invoice:Invoice users:Vector<User> = payments.PaymentForm;
+ payments.paymentReceiptStars#dabbf83a flags:# date:int bot_id:long title:string description:string photo:flags.2?WebDocument invoice:Invoice currency:string total_amount:long transaction_id:string users:Vector<User> = payments.PaymentReceipt;
+ payments.starsStatus#8cf4ee60 flags:# balance:long history:Vector<StarsTransaction> next_offset:flags.0?string chats:Vector<Chat> users:Vector<User> = payments.StarsStatus;
+ starsTopupOption#bd915c0 flags:# extended:flags.1?true stars:long store_product:flags.0?string currency:string amount:long = StarsTopupOption;
+ starsTransaction#cc7079b2 flags:# refund:flags.3?true id:string stars:long date:int peer:StarsTransactionPeer title:flags.0?string description:flags.1?string photo:flags.2?WebDocument = StarsTransaction;
+ starsTransactionPeer#d80da15d peer:Peer = StarsTransactionPeer;
+ starsTransactionPeerAppStore#b457b375 = StarsTransactionPeer;
+ starsTransactionPeerFragment#e92fd902 = StarsTransactionPeer;
+ starsTransactionPeerPlayMarket#7b560a0b = StarsTransactionPeer;
+ starsTransactionPeerPremiumBot#250dbaf8 = StarsTransactionPeer;
+ starsTransactionPeerUnsupported#95f2bfe4 = StarsTransactionPeer;
+ updateStarsBalance#fb85198 balance:long = Update;
```

[`factCheck`](../../constructor/factCheck/README.md) , [`inputInvoiceStars`](../../constructor/inputInvoiceStars/README.md) , [`payments.paymentFormStars`](../../constructor/payments.paymentFormStars/README.md) , [`payments.paymentReceiptStars`](../../constructor/payments.paymentReceiptStars/README.md) , [`payments.starsStatus`](../../constructor/payments.starsStatus/README.md) , [`starsTopupOption`](../../constructor/starsTopupOption/README.md) , [`starsTransaction`](../../constructor/starsTransaction/README.md) , [`starsTransactionPeer`](../../constructor/starsTransactionPeer/README.md) , [`starsTransactionPeerAppStore`](../../constructor/starsTransactionPeerAppStore/README.md) , [`starsTransactionPeerFragment`](../../constructor/starsTransactionPeerFragment/README.md) , [`starsTransactionPeerPlayMarket`](../../constructor/starsTransactionPeerPlayMarket/README.md) , [`starsTransactionPeerPremiumBot`](../../constructor/starsTransactionPeerPremiumBot/README.md) , [`starsTransactionPeerUnsupported`](../../constructor/starsTransactionPeerUnsupported/README.md) , [`updateStarsBalance`](../../constructor/updateStarsBalance/README.md)

### Changed 3

```diff
- inputMediaInvoice#8eb5a6d5 flags:# title:string description:string photo:flags.0?InputWebDocument invoice:Invoice payload:bytes provider:string provider_data:DataJSON start_param:flags.1?string extended_media:flags.2?InputMedia = InputMedia;
+ inputMediaInvoice#405fef0d flags:# title:string description:string photo:flags.0?InputWebDocument invoice:Invoice payload:bytes provider:flags.3?string provider_data:DataJSON start_param:flags.1?string extended_media:flags.2?InputMedia = InputMedia;
- message#bde09c2e flags:# out:flags.1?true mentioned:flags.4?true media_unread:flags.5?true silent:flags.13?true post:flags.14?true from_scheduled:flags.18?true legacy:flags.19?true edit_hide:flags.21?true pinned:flags.24?true noforwards:flags.26?true invert_media:flags.27?true flags2:# offline:flags2.1?true id:int from_id:flags.8?Peer from_boosts_applied:flags.29?int peer_id:Peer saved_peer_id:flags.28?Peer fwd_from:flags.2?MessageFwdHeader via_bot_id:flags.11?long via_business_bot_id:flags2.0?long reply_to:flags.3?MessageReplyHeader date:int message:string media:flags.9?MessageMedia reply_markup:flags.6?ReplyMarkup entities:flags.7?Vector<MessageEntity> views:flags.10?int forwards:flags.10?int replies:flags.23?MessageReplies edit_date:flags.15?int post_author:flags.16?string grouped_id:flags.17?long reactions:flags.20?MessageReactions restriction_reason:flags.22?Vector<RestrictionReason> ttl_period:flags.25?int quick_reply_shortcut_id:flags.30?int effect:flags2.2?long = Message;
+ message#94345242 flags:# out:flags.1?true mentioned:flags.4?true media_unread:flags.5?true silent:flags.13?true post:flags.14?true from_scheduled:flags.18?true legacy:flags.19?true edit_hide:flags.21?true pinned:flags.24?true noforwards:flags.26?true invert_media:flags.27?true flags2:# offline:flags2.1?true id:int from_id:flags.8?Peer from_boosts_applied:flags.29?int peer_id:Peer saved_peer_id:flags.28?Peer fwd_from:flags.2?MessageFwdHeader via_bot_id:flags.11?long via_business_bot_id:flags2.0?long reply_to:flags.3?MessageReplyHeader date:int message:string media:flags.9?MessageMedia reply_markup:flags.6?ReplyMarkup entities:flags.7?Vector<MessageEntity> views:flags.10?int forwards:flags.10?int replies:flags.23?MessageReplies edit_date:flags.15?int post_author:flags.16?string grouped_id:flags.17?long reactions:flags.20?MessageReactions restriction_reason:flags.22?Vector<RestrictionReason> ttl_period:flags.25?int quick_reply_shortcut_id:flags.30?int effect:flags2.2?long factcheck:flags2.3?FactCheck = Message;
- messageEntityBlockquote#20df5d0 offset:int length:int = MessageEntity;
+ messageEntityBlockquote#f1ccaaac flags:# collapsed:flags.0?true offset:int length:int = MessageEntity;
```

[`inputMediaInvoice`](../../constructor/inputMediaInvoice/README.md) , [`message`](../../constructor/message/README.md) , [`messageEntityBlockquote`](../../constructor/messageEntityBlockquote/README.md)

## Types `+5`

### Added 5

[`FactCheck`](../../type/FactCheck/README.md) , [`payments.StarsStatus`](../../type/payments.StarsStatus/README.md) , [`StarsTopupOption`](../../type/StarsTopupOption/README.md) , [`StarsTransaction`](../../type/StarsTransaction/README.md) , [`StarsTransactionPeer`](../../type/StarsTransactionPeer/README.md)
