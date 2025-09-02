using System;
using System.Collections;
using System.Collections.Generic;
using System.Linq;
using System.Text;
using System.Windows;
using System.Windows.Controls;
using System.Windows.Data;
using System.Windows.Documents;
using System.Windows.Input;
using System.Windows.Media;
using System.Windows.Media.Imaging;
using System.Windows.Navigation;
using System.Windows.Shapes;
using System.Windows.Media.Animation;
using WPFUtils;

namespace OdIgrackeDoRacunara
{
    /// <summary>
    /// Interaction logic for ContentElementiKalkulatora.xaml
    /// </summary>
    ///
    public partial class ContentElementiPage : Page
    {
        SolidColorBrush hitRectangleColor;
        // Referenca na trenutno pogodjen cetvorougao
        private Rectangle hitRectangle;
        // Referenca na prethodno pogodjen cetvorougao
        private Rectangle lastHitRectangle;
        // Referenca na "kontejner" pogodjenog cetvorougla
        private Path shape;
        // Sadrzaj trenutno pogodjen TextBlock
        private string tbText = String.Empty;
        // Korisnik kliknuo van predefinisanih oblika
        private bool shapeOnly = true;
        // Lista sadrzi elemete tip Shape sadrzanih
        // u odredjenom canvasu kako bi se moglo manipulisati njima
        private List<Shape> elementList = new List<Shape>();
        private bool isAllElementsButtonHit = false;
        private int currentElement = -1;

        public ContentElementiPage()
        {
            InitializeComponent();

            foreach (Shape s in canvas.Children)
            {
                if (s is Shape)
                {
                    elementList.Add(s);
                }
            }
            buttonPrev.Visibility = System.Windows.Visibility.Hidden;
            hitRectangleColor = (SolidColorBrush)this.Resources["rectangleColorBrush"];
        }

        private void ButtonBack_Click(object sender, RoutedEventArgs e)
        {
            NavigationService nav = NavigationService.GetNavigationService(this);
            nav.Navigate(new Uri("ContentMenu.xaml", UriKind.Relative));
        }

        private void ButtonRefresh_Click(object sender, RoutedEventArgs e)
        {
            isAllElementsButtonHit = isAllElementsButtonHit ? isAllElementsButtonHit = false : isAllElementsButtonHit = true;

            if (isAllElementsButtonHit)
            {
                foreach (Shape s in elementList)
                {
                    Effects.FadeIn(s);
                }
                buttonNext.Visibility = System.Windows.Visibility.Hidden;
                buttonPrev.Visibility = System.Windows.Visibility.Hidden;
                if (hitRectangle != null)
                    hitRectangle.Fill = Brushes.Transparent;
 
                frameInfo.Navigate(new Uri("ContentCalculatorElements.xaml", UriKind.Relative));
            }
            else
            {
                foreach (Shape s in elementList)
                {
                    Effects.FadeOut(s);
                }

                if (currentElement >= 0 && currentElement < elementList.Count)
                    Effects.FadeIn(elementList[currentElement]);
                SetNavButtonVisibility();
                if (hitRectangle != null)
                    hitRectangle.Fill = hitRectangleColor;
                DisplayElementInfo(currentElement);
            }
        }

        private void MouseLeftButtonUp_CalcGrid(object sender, MouseButtonEventArgs e)
        {
            Grid grid = (Grid)sender;
            Point point = Mouse.GetPosition((UIElement)sender);
            shapeOnly = true;

            if (isAllElementsButtonHit)
                return;

            VisualTreeHelper.HitTest(grid, null, new HitTestResultCallback(GridRectangleHitTest), new PointHitTestParameters(point));

            // Ako je korisnik kliknuo na shape izvan povrsine predefinisanih oblika.
            if (shapeOnly)
                return;
 
            if (!hitRectangle.Equals(lastHitRectangle))
            {
                hitRectangle.Fill = hitRectangleColor;
                Effects.Fade(shape, shape.Parent as Panel, FadeType.In, FadeType.Out);

                for (int i = 0; i < elementList.Count; i++)
                {
                    if (shape.Equals(elementList[i]))
                    {
                        currentElement = i;
                        break;
                    }
                }

                SetNavButtonVisibility();
                DisplayElementInfo(currentElement);

                if (lastHitRectangle != null)
                {
                    lastHitRectangle.Fill = Brushes.Transparent;
                }
            }
            else
            {
                hitRectangle.Fill = Brushes.Transparent;
                Effects.Fade(shape, shape.Parent as Panel, FadeType.Out, FadeType.Out);
                hitRectangle = null;
                tbText = String.Empty;
                currentElement = -1;
                SetNavButtonVisibility();
                DisplayElementInfo(-1);
            }
        }

        private void DisplayElementInfo(int currElement)
        {
            String additionalInfo = GenerateAdditionalInfo(tbText);
            ContentCalculatorFunctional contentCalculatorFunctional = null;
            ContentCalculatorNum contentCalculatorNum = null;
            ContentCalculatorOp contentCalculatorOp = null;

            switch (currentElement)
            {
                case 0:
                    frameInfo.Navigate(new Uri("ContentCalculatorDisplay.xaml", UriKind.Relative));
                    break;
                case 1:
                    if (String.IsNullOrEmpty(additionalInfo))
                    {
                        contentCalculatorFunctional = new ContentCalculatorFunctional();
                    }
                    else
                    {
                        contentCalculatorFunctional = new ContentCalculatorFunctional(additionalInfo);
                    }

                    frameInfo.Navigate(contentCalculatorFunctional);
                    break;
                case 2:
                    if (String.IsNullOrEmpty(additionalInfo))
                    {
                        contentCalculatorNum = new ContentCalculatorNum();
                    }
                    else
                    {                       
                        additionalInfo = String.Format("- služi za unos cifre {0}", additionalInfo);
                        contentCalculatorNum = new ContentCalculatorNum(additionalInfo);
                    }

                    frameInfo.Navigate(contentCalculatorNum);
                    break;
                case 3:
                    if (String.IsNullOrEmpty(additionalInfo))
                    {
                        contentCalculatorOp = new ContentCalculatorOp();
                    }
                    else
                    {
                        contentCalculatorOp = new ContentCalculatorOp(additionalInfo);
                    }
                    
                    frameInfo.Navigate(contentCalculatorOp);
                    break;
                default:
                    frameInfo.Navigate(new Uri("ContentCalculatorInfo.xaml", UriKind.Relative));      
                    break;
            };
        }

        #region HitTestResultCallback
        // Izdvaja iz VisualTree-a pogodjeno dugme (cetvorougao) kalkulatora i path shape koji se nalazi na nivou ispod.
        public HitTestResultBehavior GridRectangleHitTest(HitTestResult result)
        {
            if (result.VisualHit.GetType().BaseType == typeof(Shape))
            {
                if (result.VisualHit.GetType() == typeof(Rectangle))
                {
                    shapeOnly = false;
                    lastHitRectangle = hitRectangle;
                    hitRectangle = result.VisualHit as Rectangle;
                    tbText = hitRectangle.Name;
                    return HitTestResultBehavior.Continue;
                }
                if (result.VisualHit.GetType() == typeof(Path))
                {
                    shape = result.VisualHit as Path;
                    return HitTestResultBehavior.Continue;
                }
            }
            return HitTestResultBehavior.Continue;
        }
        #endregion

        private void ButtonRight_Click(object sender, RoutedEventArgs e)
        {
            if (currentElement < elementList.Count - 1)
            {
                Shape s = elementList[++currentElement];
                Effects.Fade(s, s.Parent as Panel, FadeType.In, FadeType.Out);
                buttonPrev.Visibility = System.Windows.Visibility.Visible;
                if (hitRectangle != null)
                {
                    hitRectangle.Fill = Brushes.Transparent;
                    hitRectangle = null;
                    tbText = String.Empty;
                }
                DisplayElementInfo(currentElement);
            }
            else
            {
                Effects.FadeOut(elementList[currentElement]);
                currentElement = elementList.Count;
                buttonNext.Visibility = System.Windows.Visibility.Hidden;
                DisplayElementInfo(-1);
            }
        }

        private void ButtonLeft_Click(object sender, RoutedEventArgs e)
        {

            if (currentElement > 0)
            {
                Shape s = elementList[--currentElement];
                Effects.Fade(s, s.Parent as Panel, FadeType.In, FadeType.Out);
                buttonNext.Visibility = System.Windows.Visibility.Visible;
                if (hitRectangle != null)
                {
                    hitRectangle.Fill = Brushes.Transparent;
                    hitRectangle = null;
                    tbText = String.Empty;
                }
                DisplayElementInfo(currentElement);
            }
            else
            {
                Effects.FadeOut(elementList[currentElement]);
                currentElement = -1;
                buttonPrev.Visibility = System.Windows.Visibility.Hidden;
                DisplayElementInfo(-1);
            }
        }

        private void SetNavButtonVisibility()
        {
            if (currentElement >= 0 && currentElement < elementList.Count)
            {
                buttonPrev.Visibility = System.Windows.Visibility.Visible;
                buttonNext.Visibility = System.Windows.Visibility.Visible;
            }
            else if (currentElement < 0)
            {
                buttonPrev.Visibility = System.Windows.Visibility.Hidden;
                buttonNext.Visibility = System.Windows.Visibility.Visible;
            }
            else
            {
                buttonPrev.Visibility = System.Windows.Visibility.Visible;
                buttonNext.Visibility = System.Windows.Visibility.Hidden;
            }
        }

        private string GenerateAdditionalInfo(string buttonContent)
        {
            String additionalInfo = String.Empty;

            switch (buttonContent)
            {
                case "BC":
                    additionalInfo = "- taster C služi za vraćanje kalkulatora u početno stanje\n- C je skraćenica od engleske reči Clear sa značenjem poništi";
                    break;
                case "BBS":
                    additionalInfo = "- taster BS služi za brisanje poslednje cifre u broju koji unosiš\n- BS je skraćenica od engleske reči Back Space sa značenjem jedan korak unazad";
                    break;
                case "expander":
                    additionalInfo = "- pritisak na dugme otkriva pomoćni ekran na kom možeš da pogledaš ostatak pri deljenju\n- ponovni pritisak sakriva pomoćni ekran";
                    break;
                case "BAdd":
                    additionalInfo = "- dugme + predstavlja računsku operaciju sabiranja";
                    break;
                case "BSub":
                    additionalInfo = "- dugme - predstavlja računsku operaciju oduzimanja";
                    break;
                case "BMul":
                    additionalInfo = "- dugme x predstavlja računsku operaciju množenja";
                    break;
                case "BDiv":
                    additionalInfo = "- dugme : predstavlja računsku operaciju deljenja";
                    break;
                case "BEqu":
                    additionalInfo = "- pritiskom na dugme = dobijaš rezultat koji se ispisuje na ekranu";
                    break;
                case "B0":
                    additionalInfo = "0";
                    break;
                case "B1":
                    additionalInfo = "1";
                    break;
                case "B2":
                    additionalInfo = "2";
                    break;
                case "B3":
                    additionalInfo = "3";
                    break;
                case "B4":
                    additionalInfo = "4";
                    break;
                case "B5":
                    additionalInfo = "5";
                    break;
                case "B6":
                    additionalInfo = "6";
                    break;
                case "B7":
                    additionalInfo = "7";
                    break;
                case "B8":
                    additionalInfo = "8";
                    break;
                case "B9":
                    additionalInfo = "9";
                    break;
            }

            return additionalInfo;
        }

        private void InfoButton_Click(object sender, RoutedEventArgs e)
        {
            HelpWindowElementi wnd = new HelpWindowElementi();
            wnd.ShowDialog();
        }
    }
}
