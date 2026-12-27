[Overview](../../README.md) / [Layers](../../layers.md) / Layer 64

# Layer 64

Compared with layer 63

* Source : [DrKLO/Telegram](https://raw.githubusercontent.com/DrKLO/Telegram/21bdbae716ea9dc8f6fddad2a1833d75dbe5c523/TMessagesProj_AppTests/tlscheme/64.json)
* Files : `64.json`
* Previous : [Layer 63](../../layer/63/README.md)
* Next : [Layer 65](../../layer/65/README.md)
* LiveProto TL : [tl.liveproto.dev/layer/64/](https://tl.liveproto.dev/layer/64/)

## Methods `+15`

### Added 15

```diff
+ account.getTmpPassword#4a82327e password_hash:bytes period:int = account.TmpPassword;
+ messages.setBotPrecheckoutResults#9c2dd95 flags:# success:flags.1?true query_id:long error:flags.0?string = Bool;
+ messages.setBotShippingResults#e5f672fa flags:# query_id:long error:flags.0?string shipping_options:flags.1?Vector<ShippingOption> = Bool;
+ messages.uploadMedia#519bc2b1 peer:InputPeer media:InputMedia = MessageMedia;
+ payments.clearSavedInfo#d83d70c1 flags:# credentials:flags.0?true info:flags.1?true = Bool;
+ payments.getPaymentForm#99f09745 msg_id:int = payments.PaymentForm;
+ payments.getPaymentReceipt#a092a980 msg_id:int = payments.PaymentReceipt;
+ payments.getSavedInfo#227d824b = payments.SavedInfo;
+ payments.sendPaymentForm#2b8879b3 flags:# msg_id:int requested_info_id:flags.0?string shipping_option_id:flags.1?string credentials:InputPaymentCredentials = payments.PaymentResult;
+ payments.validateRequestedInfo#770a8e74 flags:# save:flags.0?true msg_id:int info:PaymentRequestedInfo = payments.ValidatedRequestedInfo;
+ stickers.addStickerToSet#8653febe stickerset:InputStickerSet sticker:InputStickerSetItem = messages.StickerSet;
+ stickers.changeStickerPosition#ffb6d4ca sticker:InputDocument position:int = messages.StickerSet;
+ stickers.createStickerSet#9bd86e6a flags:# masks:flags.0?true user_id:InputUser title:string short_name:string stickers:Vector<InputStickerSetItem> = messages.StickerSet;
+ stickers.removeStickerFromSet#f7760f51 sticker:InputDocument = messages.StickerSet;
+ upload.getWebFile#24e6818d location:InputWebFileLocation offset:int limit:int = upload.WebFile;
```

[`account.getTmpPassword`](../../method/account.getTmpPassword/README.md) , [`messages.setBotPrecheckoutResults`](../../method/messages.setBotPrecheckoutResults/README.md) , [`messages.setBotShippingResults`](../../method/messages.setBotShippingResults/README.md) , [`messages.uploadMedia`](../../method/messages.uploadMedia/README.md) , [`payments.clearSavedInfo`](../../method/payments.clearSavedInfo/README.md) , [`payments.getPaymentForm`](../../method/payments.getPaymentForm/README.md) , [`payments.getPaymentReceipt`](../../method/payments.getPaymentReceipt/README.md) , [`payments.getSavedInfo`](../../method/payments.getSavedInfo/README.md) , [`payments.sendPaymentForm`](../../method/payments.sendPaymentForm/README.md) , [`payments.validateRequestedInfo`](../../method/payments.validateRequestedInfo/README.md) , [`stickers.addStickerToSet`](../../method/stickers.addStickerToSet/README.md) , [`stickers.changeStickerPosition`](../../method/stickers.changeStickerPosition/README.md) , [`stickers.createStickerSet`](../../method/stickers.createStickerSet/README.md) , [`stickers.removeStickerFromSet`](../../method/stickers.removeStickerFromSet/README.md) , [`upload.getWebFile`](../../method/upload.getWebFile/README.md)

## Constructors `+28`

### Added 28

```diff
+ account.tmpPassword#db64fd34 tmp_password:bytes valid_until:int = account.TmpPassword;
+ inputMediaInvoice#92153685 flags:# title:string description:string photo:flags.0?InputWebDocument invoice:Invoice payload:bytes provider:string start_param:string = InputMedia;
+ inputPaymentCredentials#3417d728 flags:# save:flags.0?true data:DataJSON = InputPaymentCredentials;
+ inputPaymentCredentialsSaved#c10eb2cf id:string tmp_password:bytes = InputPaymentCredentials;
+ inputStickerSetItem#ffa0a496 flags:# document:InputDocument emoji:string mask_coords:flags.0?MaskCoords = InputStickerSetItem;
+ inputWebDocument#9bed434d url:string size:int mime_type:string attributes:Vector<DocumentAttribute> = InputWebDocument;
+ inputWebFileLocation#c239d686 url:string access_hash:long = InputWebFileLocation;
+ invoice#c30aa358 flags:# test:flags.0?true name_requested:flags.1?true phone_requested:flags.2?true email_requested:flags.3?true shipping_address_requested:flags.4?true flexible:flags.5?true phone_to_provider:flags.6?true email_to_provider:flags.7?true currency:string prices:Vector<LabeledPrice> = Invoice;
+ keyboardButtonBuy#afd93fbb text:string = KeyboardButton;
+ labeledPrice#cb296bf8 label:string amount:long = LabeledPrice;
+ messageActionPaymentSent#40699cd0 currency:string total_amount:long = MessageAction;
+ messageActionPaymentSentMe#8f31b327 flags:# currency:string total_amount:long payload:bytes info:flags.0?PaymentRequestedInfo shipping_option_id:flags.1?string charge:PaymentCharge = MessageAction;
+ messageMediaInvoice#84551347 flags:# shipping_address_requested:flags.1?true test:flags.3?true title:string description:string photo:flags.0?WebDocument receipt_msg_id:flags.2?int currency:string total_amount:long start_param:string = MessageMedia;
+ paymentCharge#ea02c27e id:string provider_charge_id:string = PaymentCharge;
+ paymentRequestedInfo#909c3f94 flags:# name:flags.0?string phone:flags.1?string email:flags.2?string shipping_address:flags.3?PostAddress = PaymentRequestedInfo;
+ payments.paymentForm#3f56aea3 flags:# can_save_credentials:flags.2?true password_missing:flags.3?true bot_id:int invoice:Invoice provider_id:int url:string native_provider:flags.4?string native_params:flags.4?DataJSON saved_info:flags.0?PaymentRequestedInfo saved_credentials:flags.1?PaymentSavedCredentials users:Vector<User> = payments.PaymentForm;
+ payments.paymentReceipt#500911e1 flags:# date:int bot_id:int invoice:Invoice provider_id:int info:flags.0?PaymentRequestedInfo shipping:flags.1?ShippingOption currency:string total_amount:long credentials_title:string users:Vector<User> = payments.PaymentReceipt;
+ payments.paymentResult#4e5f810d updates:Updates = payments.PaymentResult;
+ payments.paymentVerficationNeeded#6b56b921 url:string = payments.PaymentResult;
+ payments.savedInfo#fb8fe43c flags:# has_saved_credentials:flags.1?true saved_info:flags.0?PaymentRequestedInfo = payments.SavedInfo;
+ payments.validatedRequestedInfo#d1451883 flags:# id:flags.0?string shipping_options:flags.1?Vector<ShippingOption> = payments.ValidatedRequestedInfo;
+ paymentSavedCredentialsCard#cdc27a1f id:string title:string = PaymentSavedCredentials;
+ postAddress#1e8caaeb street_line1:string street_line2:string city:string state:string country_iso2:string post_code:string = PostAddress;
+ shippingOption#b6213cdf id:string title:string prices:Vector<LabeledPrice> = ShippingOption;
+ updateBotPrecheckoutQuery#5d2f3aa9 flags:# query_id:long user_id:int payload:bytes info:flags.0?PaymentRequestedInfo shipping_option_id:flags.1?string currency:string total_amount:long = Update;
+ updateBotShippingQuery#e0cdc940 query_id:long user_id:int payload:bytes shipping_address:PostAddress = Update;
+ upload.webFile#21e753bc size:int mime_type:string file_type:storage.FileType mtime:int bytes:bytes = upload.WebFile;
+ webDocument#c61acbd8 url:string access_hash:long size:int mime_type:string attributes:Vector<DocumentAttribute> dc_id:int = WebDocument;
```

[`account.tmpPassword`](../../constructor/account.tmpPassword/README.md) , [`inputMediaInvoice`](../../constructor/inputMediaInvoice/README.md) , [`inputPaymentCredentials`](../../constructor/inputPaymentCredentials/README.md) , [`inputPaymentCredentialsSaved`](../../constructor/inputPaymentCredentialsSaved/README.md) , [`inputStickerSetItem`](../../constructor/inputStickerSetItem/README.md) , [`inputWebDocument`](../../constructor/inputWebDocument/README.md) , [`inputWebFileLocation`](../../constructor/inputWebFileLocation/README.md) , [`invoice`](../../constructor/invoice/README.md) , [`labeledPrice`](../../constructor/labeledPrice/README.md) , [`messageActionPaymentSent`](../../constructor/messageActionPaymentSent/README.md) , [`messageActionPaymentSentMe`](../../constructor/messageActionPaymentSentMe/README.md) , [`messageMediaInvoice`](../../constructor/messageMediaInvoice/README.md) , [`paymentCharge`](../../constructor/paymentCharge/README.md) , [`paymentRequestedInfo`](../../constructor/paymentRequestedInfo/README.md) , [`payments.paymentForm`](../../constructor/payments.paymentForm/README.md) , [`payments.paymentReceipt`](../../constructor/payments.paymentReceipt/README.md) , [`payments.paymentResult`](../../constructor/payments.paymentResult/README.md) , [`payments.savedInfo`](../../constructor/payments.savedInfo/README.md) , [`payments.validatedRequestedInfo`](../../constructor/payments.validatedRequestedInfo/README.md) , [`paymentSavedCredentialsCard`](../../constructor/paymentSavedCredentialsCard/README.md) , [`postAddress`](../../constructor/postAddress/README.md) , [`shippingOption`](../../constructor/shippingOption/README.md) , [`updateBotPrecheckoutQuery`](../../constructor/updateBotPrecheckoutQuery/README.md) , [`updateBotShippingQuery`](../../constructor/updateBotShippingQuery/README.md) , [`upload.webFile`](../../constructor/upload.webFile/README.md) , [`webDocument`](../../constructor/webDocument/README.md)

## Types `+19`

### Added 19

[`account.TmpPassword`](../../type/account.TmpPassword/README.md) , [`InputPaymentCredentials`](../../type/InputPaymentCredentials/README.md) , [`InputStickerSetItem`](../../type/InputStickerSetItem/README.md) , [`InputWebDocument`](../../type/InputWebDocument/README.md) , [`InputWebFileLocation`](../../type/InputWebFileLocation/README.md) , [`Invoice`](../../type/Invoice/README.md) , [`LabeledPrice`](../../type/LabeledPrice/README.md) , [`PaymentCharge`](../../type/PaymentCharge/README.md) , [`PaymentRequestedInfo`](../../type/PaymentRequestedInfo/README.md) , [`payments.PaymentForm`](../../type/payments.PaymentForm/README.md) , [`payments.PaymentReceipt`](../../type/payments.PaymentReceipt/README.md) , [`payments.PaymentResult`](../../type/payments.PaymentResult/README.md) , [`payments.SavedInfo`](../../type/payments.SavedInfo/README.md) , [`payments.ValidatedRequestedInfo`](../../type/payments.ValidatedRequestedInfo/README.md) , [`PaymentSavedCredentials`](../../type/PaymentSavedCredentials/README.md) , [`PostAddress`](../../type/PostAddress/README.md) , [`ShippingOption`](../../type/ShippingOption/README.md) , [`upload.WebFile`](../../type/upload.WebFile/README.md) , [`WebDocument`](../../type/WebDocument/README.md)
