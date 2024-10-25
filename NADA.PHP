USE [B2CStagingDB_v3_2]
GO
/****** Object:  StoredProcedure [dbo].[sp_product_upsert]    Script Date: 02/02/2024 03:59:32 p.m. ******/
SET ANSI_NULLS ON
GO
SET QUOTED_IDENTIFIER ON
GO
ALTER PROCEDURE [dbo].[sp_product_upsert] 
	@ERP_SKU_Code nvarchar(100),
	@Web_Item_ID nvarchar(100) = NULL,
	@Web_Destination nvarchar(100),
	@Is_Updated bit = NULL,
	@Is_Deleted bit = NULL,
	@quantity float = NULL,
	@quantity_2 float = NULL,
	@quantity_3 float = NULL,
	@price money = NULL,
	@price_2 money = NULL,
	@price_3 money = NULL,
	@price_4 money = NULL,
	@currency nvarchar(100) = NULL,
	@tax_code nvarchar(100) = NULL,
	@category_code int = NULL,
	@category_code_2 int = NULL,
	@category_code_3 text = NULL,
	@title nvarchar(1000) = NULL,
	@description text = NULL,
	@description_2 text = NULL,
	@description_3 text = NULL,
	@manufacturer nvarchar(100) = NULL,
	@image_url nvarchar(1000) = 'https://citas.laguaca.cr/imagenes/tlinea/logos/lgo_Guaca.png',
	@image_url2 nvarchar(1000) = NULL,
	@image_url3 nvarchar(1000) = 'https://citas.laguaca.cr/imagenes/tlinea/logos/lgo_Guaca.png',
	@image_url4 nvarchar(1000) = NULL,
	@image_url5 nvarchar(1000) = NULL,
	@image_url6 nvarchar(1000) = NULL,
	@weight float = NULL,
	@goods_location nvarchar(100) = NULL,
	@date_created datetime = NULL,
	@date_modified datetime = NULL,
	@listing_status nvarchar(100) = NULL,
	@xml_data xml = NULL,
	@TC_SyncStatus nvarchar(100) = NULL,
	@TC_ProcessStatus nvarchar(100) = NULL,
	@TC_ErrorDate datetime = NULL,
	@TC_FailCount_Increment bit = NULL,
	@TC_FailCount_Reset bit = NULL,
	@TC_Message nvarchar(1000) = NULL,
	@TC_TaskID int = NULL,
	@TC_SessionKey nvarchar(100) = NULL,
	@TC_Spare1 nvarchar(1000) = NULL,
	@TC_Spare2 nvarchar(1000) = NULL,
	@TC_Spare3 nvarchar(1000) = NULL,
	@TC_Spare4 nvarchar(1000) = NULL,
	@TC_Spare5 nvarchar(1000) = NULL,
	@TC_Spare6 nvarchar(1000) = NULL,
	@TC_Spare7 nvarchar(1000) = NULL,
	@TC_Spare8 nvarchar(1000) = NULL,
	@TC_Spare9 nvarchar(1000) = NULL,
	@TC_Spare10 nvarchar(1000) = NULL,
	@universal_product nvarchar(1000) = NULL,
	@ERP_product_id int = NULL,
	@Sync_Images bit = NULL,
	@Sync_Attributes bit = NULL,
	@Sync_Categories bit = NULL,
	@Sync_MMYM bit = NULL,
	@Sync_Description bit = NULL,
	@Sync_Description_2 bit = NULL,
	@Amazon_SubmissionID nvarchar(100) = NULL,
	@Allow_Insert bit = 1,
	@pack_size float = NULL
AS 
	SET NOCOUNT ON 
	SET XACT_ABORT ON  
	
	BEGIN TRANSACTION

	DECLARE @fail_count int

	IF EXISTS (
		SELECT [product_id]
		FROM   [dbo].[tbl_product]
		WHERE  [ERP_SKU_Code] = @ERP_SKU_Code
			AND [Web_Destination] = @Web_Destination
	)
	BEGIN
		SET @fail_count = (
			SELECT [TC_FailCount]
			FROM   [dbo].[tbl_product]
			WHERE  [ERP_SKU_Code] = @ERP_SKU_Code
				AND [Web_Destination] = @Web_Destination
		)

		IF @TC_FailCount_Increment = 1
		BEGIN
			SET @fail_count = ISNULL(@fail_count, 0) + 1
		END
		ELSE
		BEGIN
			IF @TC_FailCount_Reset = 1
			BEGIN
				SET @fail_count = NULL
			END
		END

		UPDATE [dbo].[tbl_product]
		SET    [Web_Item_ID] = ISNULL(@Web_Item_ID, Web_Item_ID), [Is_Updated] = ISNULL(@Is_Updated, Is_Updated), [Is_Deleted] = ISNULL(@Is_Deleted, Is_Deleted), [quantity] = ISNULL(@quantity, quantity), [quantity_2] = ISNULL(@quantity_2, quantity_2), [quantity_3] = ISNULL(@quantity_3, quantity_3), [price] = ISNULL(@price, price), [price_2] = ISNULL(@price_2, price_2), [price_3] = ISNULL(@price_3, price_3), [currency] = ISNULL(@currency, currency), [tax_code] = ISNULL(@tax_code, tax_code), [category_code] = ISNULL(@category_code, category_code), [category_code_2] = ISNULL(@category_code_2,category_code_2), [category_code_3] =  ISNULL(@category_code_3,category_code_3), [title] = ISNULL(@title, title), [description] = ISNULL(@description, description), [description_2] = ISNULL(@description_2, description_2), [description_3] = ISNULL(@description_3, description_3), [manufacturer] = ISNULL(@manufacturer, manufacturer), [image_url] = ISNULL(@image_url, image_url), [image_url2] = ISNULL(@image_url2, image_url2), [image_url3] = ISNULL(@image_url3, image_url3), [image_url4] = ISNULL(@image_url4, image_url4), [image_url5] = ISNULL(@image_url5, image_url5), [image_url6] = ISNULL(@image_url6, image_url6), [weight] = ISNULL(@weight, weight), [pack_size] = ISNULL(@pack_size, pack_size), [goods_location] = ISNULL(@goods_location, goods_location), [date_created] = ISNULL(@date_created, date_created), [date_modified] = ISNULL(@date_modified, date_modified), [listing_status] = ISNULL(@listing_status, listing_status), [xml_data] = ISNULL(@xml_data, xml_data), [TC_ModifiedDate] = GETUTCDATE(), [TC_SyncStatus] = ISNULL(@TC_SyncStatus, TC_SyncStatus), [TC_ProcessStatus] = ISNULL(@TC_ProcessStatus, TC_ProcessStatus), [TC_ErrorDate] = ISNULL(@TC_ErrorDate, TC_ErrorDate), [TC_FailCount] = @fail_count, [TC_Message] = ISNULL(@TC_Message, TC_Message), [TC_TaskID] = ISNULL(@TC_TaskID, TC_TaskID), [TC_SessionKey] = ISNULL(@TC_SessionKey, TC_SessionKey), [TC_Spare1] = ISNULL(@TC_Spare1, TC_Spare1), [TC_Spare2] = ISNULL(@TC_Spare2, TC_Spare2), [TC_Spare3] = ISNULL(@TC_Spare3, TC_Spare3), [TC_Spare4] = ISNULL(@TC_Spare4, TC_Spare4), [TC_Spare5] = ISNULL(@TC_Spare5, TC_Spare5), [TC_Spare6] = ISNULL(@TC_Spare6, TC_Spare6), [TC_Spare7] = ISNULL(@TC_Spare7, TC_Spare7), [TC_Spare8] = ISNULL(@TC_Spare8, TC_Spare8), [TC_Spare9] = ISNULL(@TC_Spare9, TC_Spare9), [TC_Spare10] = ISNULL(@TC_Spare10, TC_Spare10),  [universal_product] = ISNULL(@universal_product, universal_product), [ERP_product_id] = ISNULL(@ERP_product_id, ERP_product_id), [Sync_Images] = ISNULL(@Sync_Images, Sync_Images) , [Sync_Categories] = ISNULL(@Sync_Categories, Sync_Categories), [Sync_MMYM] = ISNULL(@Sync_MMYM, Sync_MMYM) , [Sync_Description] = ISNULL(@Sync_Description, Sync_Description) , [Sync_Description_2] = ISNULL(@Sync_Description_2, Sync_Description_2) , [Amazon_SubmissionID] = @Amazon_SubmissionID
		WHERE  [ERP_SKU_Code] = @ERP_SKU_Code
			AND [Web_Destination] = @Web_Destination
	END
	ELSE
	BEGIN
		IF @Allow_Insert = 1
		BEGIN
			INSERT INTO [dbo].[tbl_product] ([ERP_SKU_Code], [Web_Item_ID], [Web_Destination], [Is_Updated], [Is_Deleted], [quantity], [quantity_2], [quantity_3], [price], [price_2], [price_3], [currency], [tax_code], [category_code], [category_code_2] ,[category_code_3], [title], [description], [description_2], [description_3], [manufacturer], [image_url], [image_url2], [image_url3], [image_url4], [image_url5], [image_url6], [weight], [pack_size], [goods_location], [date_created], [date_modified], [listing_status], [xml_data], [TC_CreatedDate], [TC_ModifiedDate], [TC_SyncStatus], [TC_ProcessStatus], [TC_ErrorDate], [TC_FailCount], [TC_Message], [TC_TaskID], [TC_SessionKey], [TC_Spare1], [TC_Spare2], [TC_Spare3], [TC_Spare4], [TC_Spare5], [TC_Spare6], [TC_Spare7], [TC_Spare8], [TC_Spare9], [TC_Spare10], [universal_product], [ERP_product_id], [Sync_Images], [Sync_Attributes], [Sync_Categories], [Sync_MMYM], [Sync_Description], [Sync_Description_2] , [Amazon_SubmissionID])
			SELECT @ERP_SKU_Code, @Web_Item_ID, @Web_Destination, 0, 0, @quantity, @quantity_2, @quantity_3, @price, @price_2, @price_3, @currency, @tax_code, @category_code, @category_code_2, @category_code_3, @title, @description, @description_2, @description_3, @manufacturer, @image_url, @image_url2, @image_url3, @image_url4, @image_url5, @image_url6, @weight, @pack_size, @goods_location, @date_created, @date_modified, @listing_status, @xml_data, GETUTCDATE(), GETUTCDATE(), @TC_SyncStatus, @TC_ProcessStatus, @TC_ErrorDate, NULL, @TC_Message, @TC_TaskID, @TC_SessionKey, @TC_Spare1, @TC_Spare2, @TC_Spare3, @TC_Spare4, @TC_Spare5, @TC_Spare6, @TC_Spare7, @TC_Spare8, @TC_Spare9, @TC_Spare10, @universal_product,  @ERP_product_id, @Sync_Images , @Sync_Attributes, @Sync_Categories, @Sync_MMYM, @Sync_Description, @Sync_Description_2 , @Amazon_SubmissionID
		END
	END
	
	COMMIT
